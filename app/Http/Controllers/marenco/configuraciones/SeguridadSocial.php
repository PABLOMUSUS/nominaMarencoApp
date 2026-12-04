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

  public function store(Request $request)
{
    $request->validate([
        'SosCode' => 'required|string|max:255',
        'Rate'    => 'required|numeric|min:0|max:100'
    ]);

    $company = app('currentCompany');

    SocialSecurity::create([
        'SosCode'    => $request->SosCode,
        'Rate'       => $request->Rate,
        'company_id' => $company->ID
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Seguridad social agregada correctamente'
    ]);
}



public function update(Request $request, $id)
{
    $request->validate([
        'SosCode' => 'required|string|max:255',
        'Rate'    => 'required|numeric|min:0|max:100'
    ]);

    $company = app('currentCompany');

    $socialSecurity = SocialSecurity::where('ID', $id)
        ->where('company_id', $company->ID)
        ->firstOrFail();

    $socialSecurity->update([
        'SosCode' => $request->SosCode,
        'Rate'    => $request->Rate
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Seguridad social actualizada correctamente'
    ]);
}



public function destroy($id)
{
    $company = app('currentCompany');

    $socialSecurity = SocialSecurity::where('ID', $id)
        ->where('company_id', $company->ID)
        ->firstOrFail();

    $socialSecurity->delete();

    return response()->json([
        'success' => true,
        'message' => 'Seguridad social eliminada correctamente'
    ]);
}


}
