<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
        ]);

        $search = trim((string) ($filters['search'] ?? ''));

        $customers = Customer::where('tenant_id', auth()->user()->tenant_id)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('nit', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('tenant.customers.index', compact('customers', 'search'));
    }

    public function create()
    {
        return view('tenant.customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'nit' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $data['tenant_id'] = auth()->user()->tenant_id;

        Customer::create($data);

        return redirect()->route('customers.index')
            ->with('success', 'Cliente creado');
    }

    public function show(Customer $customer)
    {
        $this->authorizeCustomer($customer);

        return view('tenant.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $this->authorizeCustomer($customer);

        return view('tenant.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $this->authorizeCustomer($customer);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'nit' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $customer->update($data);

        return redirect()->route('customers.index')
            ->with('success', 'Cliente actualizado');
    }

    public function destroy(Customer $customer)
    {
        $this->authorizeCustomer($customer);
        $this->ensureCanDeleteCustomers();

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Cliente eliminado');
    }

    protected function authorizeCustomer(Customer $customer): void
    {
        $tenantId = auth()->user()->tenant_id;
        abort_if($customer->tenant_id !== $tenantId, 403);
    }

    protected function ensureCanDeleteCustomers(): void
    {
        if (! auth()->user()->canDeleteCustomers()) {
            throw new HttpException(403, 'El rol staff no puede eliminar clientes.');
        }
    }
}
