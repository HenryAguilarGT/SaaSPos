<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\TenantFelConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;

class FelConfigController extends Controller
{
    public function index()
    {
        $this->ensureCanAccessFelConfig();

        $configs = TenantFelConfig::where('tenant_id', Auth::user()->tenant_id)
            ->orderByDesc('created_at')
            ->get();

        return view('tenant.fel-configs.index', compact('configs'));
    }

    public function create()
    {
        $this->ensureCanAccessFelConfig();

        return view('tenant.fel-configs.create');
    }

    public function store(Request $request)
    {
        $this->ensureCanAccessFelConfig();

        $data = $request->validate([
            'cliente' => 'required|string|max:100',
            'usuario' => 'required|string|max:100',
            'clave' => 'required|string|max:255',
            'base_url' => 'required|url',
            'environment' => 'required|in:test,production',
            'is_active' => 'boolean',
        ]);

        $data['tenant_id'] = Auth::user()->tenant_id;
        $data['provider'] = 'ecofactura';

        if ($request->boolean('is_active')) {
            TenantFelConfig::where('tenant_id', Auth::user()->tenant_id)
                ->update(['is_active' => false]);
        }

        TenantFelConfig::create($data);

        return redirect()->route('fel-configs.index')
            ->with('success', 'Configuración FEL guardada');
    }

    public function edit(TenantFelConfig $felConfig)
    {
        $this->authorizeConfig($felConfig);
        $this->ensureCanAccessFelConfig();

        return view('tenant.fel-configs.edit', compact('felConfig'));
    }

    public function update(Request $request, TenantFelConfig $felConfig)
    {
        $this->authorizeConfig($felConfig);
        $this->ensureCanAccessFelConfig();

        $data = $request->validate([
            'cliente' => 'required|string|max:100',
            'usuario' => 'required|string|max:100',
            'clave' => 'required|string|max:255',
            'base_url' => 'required|url',
            'environment' => 'required|in:test,production',
            'is_active' => 'boolean',
        ]);

        if ($request->boolean('is_active')) {
            TenantFelConfig::where('tenant_id', Auth::user()->tenant_id)
                ->where('id', '!=', $felConfig->id)
                ->update(['is_active' => false]);
        }

        $felConfig->update($data);

        return redirect()->route('fel-configs.index')
            ->with('success', 'Configuración actualizada');
    }

    public function destroy(TenantFelConfig $felConfig)
    {
        $this->authorizeConfig($felConfig);
        $this->ensureCanAccessFelConfig();

        $felConfig->delete();

        return redirect()->route('fel-configs.index')
            ->with('success', 'Configuración eliminada');
    }

    protected function authorizeConfig(TenantFelConfig $config): void
    {
        $tenantId = Auth::user()->tenant_id;
        abort_if($config->tenant_id !== $tenantId, 403);
    }

    protected function ensureCanAccessFelConfig(): void
    {
        if (! Auth::user()->canAccessFelConfig()) {
            throw new HttpException(403, 'El rol staff no puede ver la configuración FEL.');
        }
    }
}
