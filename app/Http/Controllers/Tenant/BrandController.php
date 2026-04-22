<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
        ]);

        $search = trim((string) ($filters['search'] ?? ''));

        $brands = Brand::where('tenant_id', auth()->user()->tenant_id)
            ->withCount('products')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('tenant.brands.index', compact('brands', 'search'));
    }

    public function create()
    {
        return view('tenant.brands.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('brands', 'name')->where(fn ($query) => $query->where('tenant_id', auth()->user()->tenant_id)),
            ],
        ]);

        $data['tenant_id'] = auth()->user()->tenant_id;

        Brand::create($data);

        return redirect()->route('brands.index')
            ->with('success', 'Marca creada');
    }

    public function edit(Brand $brand)
    {
        $this->authorizeBrand($brand);

        return view('tenant.brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $this->authorizeBrand($brand);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('brands', 'name')
                    ->ignore($brand->id)
                    ->where(fn ($query) => $query->where('tenant_id', auth()->user()->tenant_id)),
            ],
        ]);

        $brand->update($data);

        return redirect()->route('brands.index')
            ->with('success', 'Marca actualizada');
    }

    public function destroy(Brand $brand)
    {
        $this->authorizeBrand($brand);

        $brand->delete();

        return redirect()->route('brands.index')
            ->with('success', 'Marca eliminada');
    }

    protected function authorizeBrand(Brand $brand): void
    {
        abort_if($brand->tenant_id !== auth()->user()->tenant_id, 403);
    }
}
