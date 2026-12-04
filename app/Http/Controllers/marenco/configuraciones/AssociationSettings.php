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

  public function store(Request $request)
{
    $request->validate([
        'Association_code' => 'required|string|max:255',
        'Association_rate' => 'required|numeric'
    ]);

    $company = app('currentCompany');

    Association::create([
        'Association_code' => $request->Association_code,
        'Association_rate' => $request->Association_rate,
        'company_id'       => $company->ID
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Asociación agregada correctamente'
    ]);
}


public function update(Request $request, $id)
{
    $request->validate([
        'Association_code' => 'required|string|max:255',
        'Association_rate' => 'required|numeric'
    ]);

    $company = app('currentCompany');

    $association = Association::where('ID', $id)
        ->where('company_id', $company->ID)
        ->firstOrFail();

    $association->update([
        'Association_code' => $request->Association_code,
        'Association_rate' => $request->Association_rate
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Asociación actualizada correctamente'
    ]);
}


public function destroy($id)
{
    $company = app('currentCompany');

    $association = Association::where('ID', $id)
        ->where('company_id', $company->ID)
        ->firstOrFail();

    $association->delete();

    return response()->json([
        'success' => true,
        'message' => 'Asociación eliminada correctamente'
    ]);
}



}
