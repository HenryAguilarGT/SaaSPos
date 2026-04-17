<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    public function returnToAdmin(Request $request)
    {
        $adminId = session('support_return_admin_id');
        $returnUrl = session('support_return_url', route('owner.tenants.index'));

        if (! $adminId) {
            return redirect()->route('dashboard')->with('error', 'No hay sesión de soporte activa.');
        }

        session()->forget(['support_return_admin_id', 'support_return_url']);

        Auth::loginUsingId($adminId);

        return redirect($returnUrl)->with('success', 'Regresaste a administración.');
    }
}
