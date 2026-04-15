<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::where('tenant_id', auth()->user()->tenant_id)
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('tenant.customers.index', compact('customers'));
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

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Cliente eliminado');
    }

    protected function authorizeCustomer(Customer $customer): void
    {
        $tenantId = auth()->user()->tenant_id;
        abort_if($customer->tenant_id !== $tenantId, 403);
    }
}
