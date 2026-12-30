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


  // GUARDAR CONFIGURACION
    public function store(Request $request)
    {
        $request->validate([
            'Salary'  => 'required|numeric|min:0',
            'Salary2' => 'required|numeric|min:0',
            'TaxRate' => 'required|numeric|min:0',
        ]);

        Settings::create([
            'Salary'  => $request->Salary,
            'Salary2' => $request->Salary2,
            'TaxRate' => $request->TaxRate,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Impuesto Salarial guardado correctamente.'
        ]);
    }

    // ACTUALIZAR CONFIGURACION
    public function update(Request $request, $id)
    {
        $request->validate([
            'Salary'  => 'required|numeric|min:0',
            'Salary2' => 'required|numeric|min:0',
            'TaxRate' => 'required|numeric|min:0',
        ]);

        $settings = Settings::findOrFail($id);

        $settings->update([
            'Salary'  => $request->Salary,
            'Salary2' => $request->Salary2,
            'TaxRate' => $request->TaxRate,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Impuesto Salarial actualizado correctamente.'
        ]);
    }

    // ELIMINAR CONFIGURACION
    public function destroy($id)
    {
        $settings = Settings::findOrFail($id);

        $settings->delete();

        return response()->json([
            'success' => true,
            'message' => 'Impuesto Salarial eliminado correctamente.'
        ]);
    }


}
