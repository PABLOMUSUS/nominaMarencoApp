<?php

namespace App\Http\Controllers\marenco\administracion;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Services\CurrentCompany;
use Illuminate\Http\Request;

class AdministraEmpresa extends Controller
{
    public function index()
    {
        $companies = auth()->user()
            ->companies()
            ->get();

            //dd($companies->toArray());

        if ($companies->isEmpty()) {
            abort(403, 'No tienes empresas asignadas.');
        }

        return view('marenco.administracion.administraEmpresa', compact('companies'));
    }

    public function store(
        Request $request,
        CurrentCompany $currentCompany
    ) {
        $request->validate([
            'company_id' => ['required', 'integer'],
        ]);

        $user = auth()->user();

    // Verificar que el usuario tenga acceso
    $company = $user->companies()
        ->where('company.ID', $request->company_id)
        ->first();

    if (!$company) {
        return redirect()
            ->route('seleccionarEmpresa')
            ->with('error', 'No tienes acceso a esta empresa.');
    }

    // Guardar empresa en sesión
    session()->put('company_id', $company->ID);

    // Guardar sesión
    session()->save();

    // Redirigir al inicio
    return redirect()->route('inicio');
    }

    public function change()
    {
        return redirect()->route('seleccionarEmpresa');
    }
}