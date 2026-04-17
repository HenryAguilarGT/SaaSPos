<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\Fel\FelService;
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

    public function index()
    {
        $sales = Sale::where('tenant_id', Auth::user()->tenant_id)
            ->with(['customer', 'electronicDocuments'])
            ->orderByDesc('sale_date')
            ->paginate(20);

        return view('tenant.sales.index', compact('sales'));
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
}
