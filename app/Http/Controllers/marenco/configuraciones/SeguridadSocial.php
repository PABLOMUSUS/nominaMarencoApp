<?php

namespace App\Http\Controllers\marenco\configuraciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SocialSecurity;

class SeguridadSocial extends Controller
{


  public function index()
  {
    $seguridadSocial = SocialSecurity::paginate(10);

    return view('marenco.configuraciones.seguridadSocial', compact('seguridadSocial'));  
  }

  // GUARDAR SEGURIDAD SOCIAL
    public function store(Request $request)
    {
        $request->validate([
            'SosCode' => 'required|string|max:255',
            'Rate' => 'required|numeric|min:0',
        ]);

        $socialSecurity = SocialSecurity::create([
            'SosCode' => $request->SosCode,
            'Rate' => $request->Rate,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Seguridad Social guardada correctamente.'
        ]);
    }

    // ACTUALIZAR SEGURIDAD SOCIAL
    public function update(Request $request, $id)
    {
        $request->validate([
            'SosCode' => 'required|string|max:255',
            'Rate' => 'required|numeric|min:0',
        ]);

        $socialSecurity = SocialSecurity::findOrFail($id);

        $socialSecurity->update([
            'SosCode' => $request->SosCode,
            'Rate' => $request->Rate,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Seguridad Social actualizada correctamente.'
        ]);
    }

    // ELIMINAR SEGURIDAD SOCIAL
    public function destroy($id)
    {
        $socialSecurity = SocialSecurity::findOrFail($id);

        $socialSecurity->delete();

        return response()->json([
            'success' => true,
            'message' => 'Seguridad Social eliminada correctamente.'
        ]);
    }

}
