<?php

namespace App\Http\Controllers\marenco\configuraciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Association;

class AssociationSettings extends Controller
{


  public function index()
  {
    $associationSettings = Association::paginate(10);

    return view('marenco.configuraciones.associationSettings', compact('associationSettings'));  
  }


  // GUARDAR ASOCIACION
    public function store(Request $request)
    {
        $request->validate([
            'Association_code' => 'required|string|max:255',
            'Association_rate' => 'required|numeric|min:0',
        ]);

        Association::create([
            'Association_code' => $request->Association_code,
            'Association_rate' => $request->Association_rate,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Asociación guardada correctamente.'
        ]);
    }

    // ACTUALIZAR ASOCIACION
    public function update(Request $request, $id)
    {
        $request->validate([
            'Association_code' => 'required|string|max:255',
            'Association_rate' => 'required|numeric|min:0',
        ]);

        $association = Association::findOrFail($id);

        $association->update([
            'Association_code' => $request->Association_code,
            'Association_rate' => $request->Association_rate,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Asociación actualizada correctamente.'
        ]);
    }

    // ELIMINAR ASOCIACION
    public function destroy($id)
    {
        $association = Association::findOrFail($id);

        $association->delete();

        return response()->json([
            'success' => true,
            'message' => 'Asociación eliminada correctamente.'
        ]);
    }


}
