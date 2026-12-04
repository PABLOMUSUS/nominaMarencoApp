<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCompanySelected
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $companyId = session('company_id');

        if (!$companyId) {
            return redirect()->route('seleccionarEmpresa');
        }

        $company = $user->companies()
        ->where('company.ID', $companyId)
        ->first();

    if (!$company) {
        session()->forget('company_id');

        return redirect()->route('seleccionarEmpresa')
            ->with('error', 'Empresa no válida.');
    }

    // Compartir empresa seleccionada con toda la aplicación
        app()->instance('currentCompany', $company);
        
    view()->share('currentCompany', $company);

        return $next($request);
    }
}
