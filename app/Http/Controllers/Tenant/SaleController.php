<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\Fel\FelService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    protected FelService $felService;

    public function __construct(FelService $felService)
    {
        $this->felService = $felService;
    }

    public function index(Request $request)
    {
        [$query, $filters] = $this->buildSalesIndexQuery($request);

        $sales = $query->paginate(20)->withQueryString();

        return view('tenant.sales.index', compact('sales', 'filters'));
    }

    public function create()
    {
        $products = Product::where('tenant_id', Auth::user()->tenant_id)
            ->where('is_active', true)
            ->get();

        $customers = Customer::where('tenant_id', Auth::user()->tenant_id)
            ->get();

        return view('tenant.sales.create', compact('products', 'customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|numeric|min:0.01',
        ]);

        $tenantId = Auth::user()->tenant_id;

        return DB::transaction(function () use ($data, $tenantId, $request) {
            $items = $data['items'];
            $invoiceMode = $request->input('invoice_mode', 'local_only');
            $customerId = $data['customer_id'] ?? null;

            $subtotal = 0;
            $saleItems = [];

            foreach ($items as $itemData) {
                $product = Product::where('id', $itemData['product_id'])
                    ->where('tenant_id', $tenantId)
                    ->firstOrFail();

                $lineTotal = $product->price * $itemData['qty'];
                $subtotal += $lineTotal;

                $saleItems[] = [
                    'product_id' => $product->id,
                    'description' => $product->name,
                    'qty' => $itemData['qty'],
                    'unit_price' => $product->price,
                    'line_total' => $lineTotal,
                ];
            }

            $taxRate = 0.12;
            $taxAmount = $subtotal * $taxRate;
            $total = $subtotal + $taxAmount;

            $sale = Sale::create([
                'tenant_id' => $tenantId,
                'customer_id' => $customerId,
                'sale_date' => now(),
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'status' => 'completed',
                'invoice_mode' => $invoiceMode,
                'should_send_to_sat' => $invoiceMode === 'fel',
            ]);

            foreach ($saleItems as $item) {
                $sale->items()->create([
                    'tenant_id' => $tenantId,
                    'description' => $item['description'],
                    'qty' => $item['qty'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);
            }

            if ($invoiceMode === 'fel') {
                try {
                    $this->felService->processFelSale($sale);
                } catch (\Exception $e) {
                    return redirect()->route('sales.show', $sale)
                        ->with('error', 'Venta creada, pero error al certificar FEL: '.$e->getMessage())
                        ->with('trigger_print', true);
                }
            }

            return redirect()->route('sales.show', $sale)
                ->with('success', 'Venta creada exitosamente')
                ->with('trigger_print', true);
        });
    }

    public function show(Sale $sale)
    {
        $this->authorizeSale($sale);

        $sale->load(['tenant', 'customer', 'items', 'electronicDocuments']);

        return view('tenant.sales.show', compact('sale'));
    }

    public function print(Sale $sale)
    {
        $this->authorizeSale($sale);

        $sale->load(['tenant', 'customer', 'items', 'electronicDocuments']);

        return view('tenant.sales.print', compact('sale'));
    }

    public function printIndex(Request $request)
    {
        [$query, $filters] = $this->buildSalesIndexQuery($request);

        $sales = $query->get();
        $tenant = Auth::user()->tenant;

        return view('tenant.sales.print-index', compact('sales', 'filters', 'tenant'));
    }

    public function destroy(Sale $sale)
    {
        $this->authorizeSale($sale);

        $sale->update(['status' => 'cancelled']);

        return redirect()->route('sales.index')
            ->with('success', 'Venta cancelada');
    }

    protected function authorizeSale(Sale $sale): void
    {
        $tenantId = Auth::user()->tenant_id;
        abort_if($sale->tenant_id !== $tenantId, 403);
    }

    protected function buildSalesIndexQuery(Request $request): array
    {
        $period = $request->string('period')->toString() ?: 'all';
        $sortBy = $request->string('sort_by')->toString() ?: 'sale_date';
        $sortDir = strtolower($request->string('sort_dir')->toString() ?: 'desc');

        $allowedSorts = ['id', 'sale_date', 'total'];
        if (! in_array($sortBy, $allowedSorts, true)) {
            $sortBy = 'sale_date';
        }

        if (! in_array($sortDir, ['asc', 'desc'], true)) {
            $sortDir = 'desc';
        }

        $filters = [
            'period' => $period,
            'day' => $request->string('day')->toString() ?: now()->toDateString(),
            'week' => $request->string('week')->toString() ?: now()->format('o-\WW'),
            'month' => $request->string('month')->toString() ?: now()->format('Y-m'),
            'sort_by' => $sortBy,
            'sort_dir' => $sortDir,
        ];

        $query = Sale::query()
            ->where('tenant_id', Auth::user()->tenant_id)
            ->with(['customer', 'electronicDocuments']);

        if ($period === 'day' && $filters['day']) {
            $query->whereDate('sale_date', $filters['day']);
        }

        if ($period === 'week' && preg_match('/^(\d{4})-W(\d{2})$/', $filters['week'], $matches)) {
            $startOfWeek = Carbon::now()->setISODate((int) $matches[1], (int) $matches[2])->startOfWeek();
            $endOfWeek = (clone $startOfWeek)->endOfWeek();
            $query->whereBetween('sale_date', [$startOfWeek, $endOfWeek]);
        }

        if ($period === 'month' && preg_match('/^(\d{4})-(\d{2})$/', $filters['month'], $matches)) {
            $startOfMonth = Carbon::createFromDate((int) $matches[1], (int) $matches[2], 1)->startOfMonth();
            $endOfMonth = (clone $startOfMonth)->endOfMonth();
            $query->whereBetween('sale_date', [$startOfMonth, $endOfMonth]);
        }

        $query->orderBy($sortBy, $sortDir);

        if ($sortBy !== 'id') {
            $query->orderByDesc('id');
        }

        return [$query, $filters];
    }
}
