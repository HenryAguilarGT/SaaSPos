<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
        ]);

        $search = trim((string) ($filters['search'] ?? ''));

        $suppliers = Supplier::where('tenant_id', auth()->user()->tenant_id)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('contact_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('nit', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('tenant.suppliers.index', compact('suppliers', 'search'));
    }

    public function create()
    {
        return view('tenant.suppliers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:1000',
            'phone' => 'nullable|string|max:30',
            'nit' => 'nullable|string|max:20',
            'contact_name' => 'nullable|string|max:255',
        ]);

        $data['tenant_id'] = auth()->user()->tenant_id;

        Supplier::create($data);

        return redirect()->route('suppliers.index')
            ->with('success', 'Proveedor creado');
    }

    public function edit(Supplier $supplier)
    {
        $this->authorizeSupplier($supplier);

        return view('tenant.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $this->authorizeSupplier($supplier);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:1000',
            'phone' => 'nullable|string|max:30',
            'nit' => 'nullable|string|max:20',
            'contact_name' => 'nullable|string|max:255',
        ]);

        $supplier->update($data);

        return redirect()->route('suppliers.index')
            ->with('success', 'Proveedor actualizado');
    }

    public function destroy(Supplier $supplier)
    {
        $this->authorizeSupplier($supplier);

        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Proveedor eliminado');
    }

    protected function authorizeSupplier(Supplier $supplier): void
    {
        $tenantId = auth()->user()->tenant_id;
        abort_if($supplier->tenant_id !== $tenantId, 403);
    }
}
