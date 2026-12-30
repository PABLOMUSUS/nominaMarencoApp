<?php

namespace App\Http\Controllers\marenco\administracion;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\LoginDetail;
use App\Services\CurrentCompany;
use Illuminate\Http\Request;

class AdministraEmpresa extends Controller
{
    public function index()
    {
        /*$companies = auth()->user()
            ->companies()
            ->get();*/

     $user = auth()->user();

    $companies = Company::whereHas('users', function ($query) use ($user) {
        $query->where('Employee_id', $user->Employee_id)
              ->whereColumn('company.ID', 'logindetail.company_id');
    })->get();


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

  /*  public function store(
    Request $request,
    CurrentCompany $currentCompany
) {
    $request->validate([
        'company_id' => ['required', 'integer'],
    ]);

    $user = auth()->user();

    // Verificar que el usuario tenga acceso a la empresa
    $company = Company::join(
        'logindetail',
        'company.ID',
        '=',
        'logindetail.company_id'
    )
    ->where('logindetail.Employee_id', $user->Employee_id)
    ->where('company.ID', $request->company_id)
    ->select('company.*')
    ->first();

    if (!$company) {
        return redirect()
            ->route('seleccionarEmpresa')
            ->with('error', 'No tienes acceso a esta empresa.');
    }

    // Guardar empresa seleccionada en sesión
    session()->put('company_id', $company->ID);

    session()->save();

    // Redirigir al inicio
    return redirect()->route('inicio');
}*/

    public function change()
    {
        return redirect()->route('seleccionarEmpresa');
    }
}