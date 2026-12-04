<?php

namespace App\Http\Controllers\marenco\configuraciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Settings;

class ImpuestoSalarial extends Controller
{

  public function index()
  {
    $impuestoSalarial = Settings::paginate(10);

    return view('marenco.configuraciones.impuestoSalarial', compact('impuestoSalarial'));  
  }

  public function store(Request $request)
{
    $request->validate([
        'Salary'  => 'required|numeric|min:0',
        'Salary2' => 'required|numeric|min:0',
        'TaxRate' => 'required|numeric|min:0|max:100'
    ]);

    Settings::create([
        'Salary'  => $request->Salary,
        'Salary2' => $request->Salary2,
        'TaxRate' => $request->TaxRate
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Impuesto Salarial agregado correctamente'
    ]);
}


public function update(Request $request, $id)
{
    $request->validate([
        'Salary'  => 'required|numeric|min:0',
        'Salary2' => 'required|numeric|min:0',
        'TaxRate' => 'required|numeric|min:0|max:100'
    ]);

    $settings = Settings::where('ID', $id)->firstOrFail();

    $settings->update([
        'Salary'  => $request->Salary,
        'Salary2' => $request->Salary2,
        'TaxRate' => $request->TaxRate
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Impuesto Salarial actualizado correctamente'
    ]);
}


public function destroy($id)
{
    $settings = Settings::where('ID', $id)->firstOrFail();

    $settings->delete();

    return response()->json([
        'success' => true,
        'message' => 'Impuesto Salarial eliminado correctamente'
    ]);
}



}
