<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductRestock;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ProductRestockController extends Controller
{
    public function index(Request $request)
    {
        $this->ensureCanManageRestocks();

        $filters = $request->validate([
            'day' => 'nullable|integer|min:1|max:31',
            'date' => 'nullable|date',
            'month' => ['nullable', 'regex:/^\d{4}\-\d{2}$/'],
        ]);

        $day = $filters['day'] ?? null;
        $date = $filters['date'] ?? null;
        $month = $filters['month'] ?? null;

        $restocks = ProductRestock::where('tenant_id', Auth::user()->tenant_id)
            ->with(['product', 'supplier', 'user'])
            ->when($day, function ($query) use ($day) {
                $query->whereDay('restocked_at', $day);
            })
            ->when($date, function ($query) use ($date) {
                $query->whereDate('restocked_at', $date);
            })
            ->when($month, function ($query) use ($month) {
                $monthDate = Carbon::createFromFormat('Y-m', $month);

                $query->whereYear('restocked_at', $monthDate->year)
                    ->whereMonth('restocked_at', $monthDate->month);
            })
            ->orderByDesc('restocked_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('tenant.restocks.index', compact('restocks', 'day', 'date', 'month'));
    }

    public function create(Request $request)
    {
        $this->ensureCanManageRestocks();

        $tenantId = Auth::user()->tenant_id;

        $products = Product::where('tenant_id', $tenantId)
            ->where('is_service', false)
            ->orderBy('name')
            ->get();

        $suppliers = Supplier::where('tenant_id', $tenantId)
            ->orderBy('name')
            ->get();

        $selectedProduct = null;
        if ($request->filled('product_id')) {
            $selectedProduct = $products->firstWhere('id', (int) $request->integer('product_id'));
        }

        return view('tenant.restocks.create', compact('products', 'suppliers', 'selectedProduct'));
    }

    public function store(Request $request)
    {
        $this->ensureCanManageRestocks();

        $tenantId = Auth::user()->tenant_id;

        $data = $request->validate([
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')->where(fn ($query) => $query->where('tenant_id', $tenantId)->where('is_service', false)),
            ],
            'supplier_id' => [
                'required',
                'integer',
                Rule::exists('suppliers', 'id')->where(fn ($query) => $query->where('tenant_id', $tenantId)),
            ],
            'quantity' => 'required|integer|min:1',
            'unit_cost_price' => 'required|numeric|min:0',
            'unit_sale_price' => 'required|numeric|min:0',
            'update_cost_price' => 'sometimes|boolean',
            'update_sale_price' => 'sometimes|boolean',
            'update_supplier' => 'sometimes|boolean',
            'restocked_at' => 'required|date',
            'notes' => 'nullable|string|max:2000',
        ]);

        $product = Product::where('tenant_id', $tenantId)
            ->where('id', $data['product_id'])
            ->firstOrFail();

        $supplier = Supplier::where('tenant_id', $tenantId)
            ->where('id', $data['supplier_id'])
            ->firstOrFail();

        $updateCostPrice = $request->boolean('update_cost_price');
        $updateSalePrice = $request->boolean('update_sale_price');
        $updateSupplier = $request->boolean('update_supplier');

        DB::transaction(function () use ($data, $product, $supplier, $tenantId, $updateCostPrice, $updateSalePrice, $updateSupplier) {
            $stockBefore = (int) $product->incoming_quantity;
            $stockAfter = $stockBefore + (int) $data['quantity'];

            $costPriceBefore = (float) $product->cost_price;
            $salePriceBefore = (float) $product->price;
            $supplierBeforeId = $product->supplier_id;

            $costPriceAfter = $updateCostPrice ? $data['unit_cost_price'] : $costPriceBefore;
            $salePriceAfter = $updateSalePrice ? $data['unit_sale_price'] : $salePriceBefore;
            $supplierAfterId = $updateSupplier ? $supplier->id : $supplierBeforeId;

            $product->update([
                'incoming_quantity' => $stockAfter,
                'cost_price' => $costPriceAfter,
                'price' => $salePriceAfter,
                'supplier_id' => $supplierAfterId,
            ]);

            ProductRestock::create([
                'tenant_id' => $tenantId,
                'product_id' => $product->id,
                'supplier_id' => $supplier->id,
                'user_id' => Auth::id(),
                'quantity' => $data['quantity'],
                'unit_cost_price' => $data['unit_cost_price'],
                'unit_sale_price' => $data['unit_sale_price'],
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'cost_price_before' => $costPriceBefore,
                'cost_price_after' => $costPriceAfter,
                'sale_price_before' => $salePriceBefore,
                'sale_price_after' => $salePriceAfter,
                'supplier_before_id' => $supplierBeforeId,
                'supplier_after_id' => $supplierAfterId,
                'updated_cost_price' => $updateCostPrice,
                'updated_sale_price' => $updateSalePrice,
                'updated_supplier' => $updateSupplier,
                'restocked_at' => $data['restocked_at'],
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return redirect()->route('restocks.index')
            ->with('success', 'Recompra registrada y stock actualizado.');
    }

    protected function ensureCanManageRestocks(): void
    {
        if (! Auth::user()->canManageRestocks()) {
            throw new HttpException(403, 'El rol staff solo puede consultar productos.');
        }
    }
}
