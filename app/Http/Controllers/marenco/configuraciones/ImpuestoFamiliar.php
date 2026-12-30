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


   // GUARDAR IMPUESTO FAMILIAR
    public function store(Request $request)
    {
        $request->validate([
            'kids_nos'  => 'required|integer|min:0',
            'Kid_Value' => 'required|numeric|min:0',
        ]);

        FamilyTax::create([
            'kids_nos'  => $request->kids_nos,
            'Kid_Value' => $request->Kid_Value,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Configuración familiar guardada correctamente.'
        ]);
    }

    // ACTUALIZAR IMPUESTO FAMILIAR
    public function update(Request $request, $id)
    {
        $request->validate([
            'kids_nos'  => 'required|integer|min:0',
            'Kid_Value' => 'required|numeric|min:0',
        ]);

        $familyTax = FamilyTax::findOrFail($id);

        $familyTax->update([
            'kids_nos'  => $request->kids_nos,
            'Kid_Value' => $request->Kid_Value,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Configuración familiar actualizada correctamente.'
        ]);
    }

    // ELIMINAR IMPUESTO FAMILIAR
    public function destroy($id)
    {
        $familyTax = FamilyTax::findOrFail($id);

        $familyTax->delete();

        return response()->json([
            'success' => true,
            'message' => 'Configuración familiar eliminada correctamente.'
        ]);
    }



}
