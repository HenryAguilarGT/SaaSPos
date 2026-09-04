<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantScope
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect('/login');
        }

        if ($user->isSuperadmin()) {
            return $next($request);
        }

        if (! $user->tenant_id) {
            return redirect('/login')->with('error', 'Tu cuenta no tiene un tenant asignado.');
        }

        if (! $user->tenant || ! $user->tenant->isApproved()) {
            return redirect('/dashboard')->with('error', 'Tu tenant aún no ha sido aprobado. Por ahora los módulos están bloqueados.');
        }

        return $next($request);
    }
}
