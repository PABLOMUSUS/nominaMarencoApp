<?php

namespace App\Http\Controllers\marenco\configuraciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FamilyTax;

class ImpuestoFamiliar extends Controller
{

  public function index()
  {
    $impuestoFamiliar = FamilyTax::paginate(10);

    return view('marenco.configuraciones.impuestoFamiliar', compact('impuestoFamiliar'));  
  }

  public function store(Request $request)
{
    $request->validate([
        'kids_nos'  => 'required|integer|min:0',
        'Kid_Value' => 'required|numeric|min:0'
    ]);

    $company = app('currentCompany');

    FamilyTax::create([
        'kids_nos'  => $request->kids_nos,
        'Kid_Value' => $request->Kid_Value,
        'company_id' => $company->ID
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Impuesto Familiar agregado correctamente'
    ]);
}


public function update(Request $request, $id)
{
    $request->validate([
        'kids_nos'  => 'required|integer|min:0',
        'Kid_Value' => 'required|numeric|min:0'
    ]);

    $company = app('currentCompany');

    $familyTax = FamilyTax::where('ID', $id)
        ->where('company_id', $company->ID)
        ->firstOrFail();

    $familyTax->update([
        'kids_nos'  => $request->kids_nos,
        'Kid_Value' => $request->Kid_Value
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Impuesto Familiar actualizado correctamente'
    ]);
}


public function destroy($id)
{
    $company = app('currentCompany');

    $familyTax = FamilyTax::where('ID', $id)
        ->where('company_id', $company->ID)
        ->firstOrFail();

    $familyTax->delete();

    return response()->json([
        'success' => true,
        'message' => 'Impuesto Familiar eliminado correctamente'
    ]);
}



}
