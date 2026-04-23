<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
        $tenant->load([
            'users' => fn ($query) => $query->withTrashed()->orderByRaw('deleted_at IS NULL DESC')->orderBy('name'),
            'felConfig',
            'products',
            'customers',
            'sales',
        ]);

        $activeUsersCount = $tenant->users()->count();
        $inactiveUsersCount = $tenant->users()->onlyTrashed()->count();

        return view('owner.tenants.show', compact('tenant', 'activeUsersCount', 'inactiveUsersCount'));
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
        $users = $tenant->users()
            ->withTrashed()
            ->orderByRaw('deleted_at IS NULL DESC')
            ->orderBy('name')
            ->paginate(20);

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

    public function editUser(Tenant $tenant, int $user)
    {
        $user = $this->findTenantUser($tenant, $user);

        return view('owner.tenants.edit-user', compact('tenant', 'user'));
    }

    public function updateUser(Request $request, Tenant $tenant, int $user)
    {
        $user = $this->findTenantUser($tenant, $user);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['tenant_admin', 'staff'])],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        return redirect()->route('owner.tenants.show', $tenant)
            ->with('success', 'Usuario actualizado.');
    }

    public function deactivateUser(Tenant $tenant, int $user)
    {
        $user = $this->findTenantUser($tenant, $user);

        if ($user->trashed()) {
            return redirect()->route('owner.tenants.show', $tenant)
                ->with('info', 'El usuario ya estaba desactivado.');
        }

        if ($this->isLastActiveTenantAdmin($tenant, $user)) {
            return redirect()->route('owner.tenants.show', $tenant)
                ->with('error', 'No puedes desactivar al último administrador activo del tenant.');
        }

        $user->delete();

        return redirect()->route('owner.tenants.show', $tenant)
            ->with('success', 'Usuario desactivado.');
    }

    public function restoreUser(Tenant $tenant, int $user)
    {
        $user = $this->findTenantUser($tenant, $user);

        if (! $user->trashed()) {
            return redirect()->route('owner.tenants.show', $tenant)
                ->with('info', 'El usuario ya está activo.');
        }

        $user->restore();

        return redirect()->route('owner.tenants.show', $tenant)
            ->with('success', 'Usuario reactivado.');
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

    protected function findTenantUser(Tenant $tenant, int $userId): User
    {
        return User::withTrashed()
            ->where('tenant_id', $tenant->id)
            ->findOrFail($userId);
    }

    protected function isLastActiveTenantAdmin(Tenant $tenant, User $user): bool
    {
        if ($user->role !== 'tenant_admin' || $user->trashed()) {
            return false;
        }

        return User::where('tenant_id', $tenant->id)
            ->where('role', 'tenant_admin')
            ->count() <= 1;
    }
}
