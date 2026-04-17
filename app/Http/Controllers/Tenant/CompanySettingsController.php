<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanySettingsController extends Controller
{
    public function edit()
    {
        $tenant = Auth::user()->tenant;

        abort_if(! $tenant, 404);

        return view('tenant.company-settings.edit', compact('tenant'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        abort_if(! $tenant, 404);
        abort_if(! $user->isTenantAdmin(), 403, 'Solo el administrador del tenant puede actualizar la empresa.');

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'legal_name' => 'nullable|string|max:255',
            'trade_name' => 'nullable|string|max:255',
            'nit' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:1000',
            'establishment_code' => 'nullable|string|max:10',
        ]);

        $tenant->update($data);

        return redirect()->route('company-settings.edit')
            ->with('success', 'La configuración de la empresa fue actualizada.');
    }
}
