<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with(['users', 'felConfig'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('owner.tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('owner.tenants.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'nit' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:30',
            'legal_name' => 'nullable|string|max:255',
            'trade_name' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'establishment_code' => 'nullable|string|max:10',
        ]);

        $data['slug'] = Str::slug($data['name']).'-'.Str::random(6);
        $data['status'] = 'pending';

        $tenant = Tenant::create($data);

        return redirect()->route('owner.tenants.show', $tenant)
            ->with('success', 'Tenant creado exitosamente');
    }

    public function show(Tenant $tenant)
    {
        $tenant->load(['users', 'felConfig', 'products', 'customers', 'sales']);

        return view('owner.tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant)
    {
        return view('owner.tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'nit' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:30',
            'legal_name' => 'nullable|string|max:255',
            'trade_name' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'establishment_code' => 'nullable|string|max:10',
        ]);

        $tenant->update($data);

        return redirect()->route('owner.tenants.show', $tenant)
            ->with('success', 'Tenant actualizado');
    }

    public function approve(Tenant $tenant)
    {
        $user = Auth::user();
        $tenant->approve($user);

        return back()->with('success', 'Tenant aprobado');
    }

    public function suspend(Tenant $tenant)
    {
        $tenant->suspend();

        return back()->with('success', 'Tenant suspendido');
    }

    public function activate(Tenant $tenant)
    {
        $tenant->update([
            'status' => 'approved',
            'is_active' => true,
        ]);

        return back()->with('success', 'Tenant activado');
    }

    public function users(Tenant $tenant)
    {
        $users = $tenant->users()->paginate(20);

        return view('owner.tenants.users', compact('tenant', 'users'));
    }

    public function createUser(Tenant $tenant)
    {
        return view('owner.tenants.create-user', compact('tenant'));
    }

    public function storeUser(Request $request, Tenant $tenant)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(['tenant_admin', 'staff'])],
        ]);

        $data['tenant_id'] = $tenant->id;

        User::create($data);

        return redirect()->route('owner.tenants.users', $tenant)
            ->with('success', 'Usuario creado');
    }

    public function supportLogin(Tenant $tenant)
    {
        $admin = $tenant->users()->where('role', 'tenant_admin')->first();

        if (! $admin) {
            return back()->with('error', 'No hay administrador en este tenant');
        }

        session([
            'support_return_admin_id' => Auth::id(),
            'support_return_url' => url()->previous(),
        ]);

        Auth::login($admin);

        return redirect('/dashboard')->with('info', 'Sesión de soporte iniciada');
    }
}
