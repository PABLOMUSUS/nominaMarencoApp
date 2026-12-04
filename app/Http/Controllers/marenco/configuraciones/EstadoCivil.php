<?php

namespace App\Http\Controllers\marenco\configuraciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FamilyTaxMarried;

class EstadoCivil extends Controller
{


  public function index()
  {
    $estadoCivil = FamilyTaxMarried::paginate(10);

    return view('marenco.configuraciones.estadoCivil', compact('estadoCivil'));  
  }


  public function store(Request $request)
{
    $request->validate([
        'Married' => 'required|string|max:255',
        'Married_Value' => 'required|numeric'
    ]);

    // Obtener empresa seleccionada
    $company = app('currentCompany');

    $estadoCivil = FamilyTaxMarried::create([
        'Married' => $request->Married,
        'Married_Value' => $request->Married_Value,
        'company_id' => $company->ID
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Estado civil agregado correctamente',
        'data' => $estadoCivil
    ]);
}
  

public function update(Request $request, $id)
{
    $request->validate([
        'Married' => 'required|string|max:255',
        'Married_Value' => 'required|numeric'
    ]);

    $company = app('currentCompany');

    $estadoCivil = FamilyTaxMarried::where('ID', $id)
        ->where('company_id', $company->ID)
        ->firstOrFail();

    $estadoCivil->update([
        'Married' => $request->Married,
        'Married_Value' => $request->Married_Value
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Estado civil actualizado correctamente'
    ]);
}


public function destroy($id)
{
    $company = app('currentCompany');

    $estadoCivil = FamilyTaxMarried::where('ID', $id)
        ->where('company_id', $company->ID)
        ->firstOrFail();

    $estadoCivil->delete();

    return response()->json([
        'success' => true,
        'message' => 'Estado civil eliminado correctamente'
    ]);
}

}
