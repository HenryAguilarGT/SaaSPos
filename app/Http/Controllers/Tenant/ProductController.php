<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
            'expiration_date' => 'nullable|date',
        ]);

        $search = trim((string) ($filters['search'] ?? ''));
        $expirationDate = $filters['expiration_date'] ?? null;

        $products = Product::where('tenant_id', auth()->user()->tenant_id)
            ->with('supplier')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%")
                        ->orWhereHas('supplier', function ($supplierQuery) use ($search) {
                            $supplierQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($expirationDate, function ($query) use ($expirationDate) {
                $query->whereDate('expiration_date', $expirationDate);
            })
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('tenant.products.index', compact('products', 'search', 'expirationDate'));
    }

    public function create()
    {
        $suppliers = Supplier::where('tenant_id', auth()->user()->tenant_id)
            ->orderBy('name')
            ->get();

        return view('tenant.products.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:50',
            'barcode' => 'nullable|string|max:100|unique:products,barcode',
            'cost_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'incoming_quantity' => 'nullable|integer|min:0',
            'is_service' => 'sometimes|boolean',
            'supplier_id' => [
                'nullable',
                'integer',
                Rule::exists('suppliers', 'id')->where(fn ($query) => $query->where('tenant_id', auth()->user()->tenant_id)),
            ],
            'is_perishable' => 'sometimes|boolean',
            'expiration_date' => 'nullable|date|required_if:is_perishable,1',
        ]);

        $data['tenant_id'] = auth()->user()->tenant_id;
        $data['is_service'] = $request->boolean('is_service');
        $data['is_perishable'] = $request->boolean('is_perishable');
        $data['incoming_quantity'] = $data['is_service'] ? 0 : ($data['incoming_quantity'] ?? 0);
        $data['expiration_date'] = $data['is_perishable'] ? $data['expiration_date'] : null;
        $data['supplier_id'] = $this->resolveSupplierId($request, $data);

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Producto creado');
    }

    public function show(Product $product)
    {
        $this->authorizeProduct($product);
        $product->load('supplier');

        return view('tenant.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $this->authorizeProduct($product);
        $suppliers = Supplier::where('tenant_id', auth()->user()->tenant_id)
            ->orderBy('name')
            ->get();

        return view('tenant.products.edit', compact('product', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeProduct($product);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:50',
            'barcode' => 'nullable|string|max:100|unique:products,barcode,' . $product->id,
            'cost_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'incoming_quantity' => 'nullable|integer|min:0',
            'is_service' => 'sometimes|boolean',
            'supplier_id' => [
                'nullable',
                'integer',
                Rule::exists('suppliers', 'id')->where(fn ($query) => $query->where('tenant_id', auth()->user()->tenant_id)),
            ],
            'is_perishable' => 'sometimes|boolean',
            'expiration_date' => 'nullable|date|required_if:is_perishable,1',
            'is_active' => 'boolean',
        ]);

        $data['is_service'] = $request->boolean('is_service');
        $data['is_perishable'] = $request->boolean('is_perishable');
        $data['is_active'] = $request->boolean('is_active');
        $data['incoming_quantity'] = $data['is_service'] ? 0 : ($data['incoming_quantity'] ?? 0);
        $data['expiration_date'] = $data['is_perishable'] ? $data['expiration_date'] : null;
        $data['supplier_id'] = $this->resolveSupplierId($request, $data);

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Producto actualizado');
    }

    public function destroy(Product $product)
    {
        $this->authorizeProduct($product);

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Producto eliminado');
    }

    protected function authorizeProduct(Product $product): void
    {
        $tenantId = auth()->user()->tenant_id;
        abort_if($product->tenant_id !== $tenantId, 403);
    }

    protected function resolveSupplierId(Request $request, array $data): ?int
    {
        $hasIncomingStock = ! $data['is_service'] && ($data['incoming_quantity'] ?? 0) > 0;
        $supplierId = $request->input('supplier_id');

        if ($hasIncomingStock && ! $supplierId) {
            throw ValidationException::withMessages([
                'supplier_id' => 'El proveedor es obligatorio cuando se registra cantidad entrante.',
            ]);
        }

        return $supplierId ? (int) $supplierId : null;
    }
}
