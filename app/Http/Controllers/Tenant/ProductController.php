<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('tenant_id', auth()->user()->tenant_id)
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('tenant.products.index', compact('products'));
    }

    public function create()
    {
        return view('tenant.products.create');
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
            'is_perishable' => 'sometimes|boolean',
            'expiration_date' => 'nullable|date|required_if:is_perishable,1',
        ]);

        $data['tenant_id'] = auth()->user()->tenant_id;
        $data['is_service'] = $request->boolean('is_service');
        $data['is_perishable'] = $request->boolean('is_perishable');
        $data['incoming_quantity'] = $data['is_service'] ? 0 : ($data['incoming_quantity'] ?? 0);
        $data['expiration_date'] = $data['is_perishable'] ? $data['expiration_date'] : null;

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Producto creado');
    }

    public function show(Product $product)
    {
        $this->authorizeProduct($product);

        return view('tenant.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $this->authorizeProduct($product);

        return view('tenant.products.edit', compact('product'));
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
            'is_perishable' => 'sometimes|boolean',
            'expiration_date' => 'nullable|date|required_if:is_perishable,1',
            'is_active' => 'boolean',
        ]);

        $data['is_service'] = $request->boolean('is_service');
        $data['is_perishable'] = $request->boolean('is_perishable');
        $data['is_active'] = $request->boolean('is_active');
        $data['incoming_quantity'] = $data['is_service'] ? 0 : ($data['incoming_quantity'] ?? 0);
        $data['expiration_date'] = $data['is_perishable'] ? $data['expiration_date'] : null;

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
}
