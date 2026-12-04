<?php

namespace App\Http\Controllers\marenco\configuraciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vacation;

class Vacaciones extends Controller
{

  public function index()
  {
    $vacaciones = Vacation::all();

    return view('marenco.configuraciones.vacaciones', compact('vacaciones'));  
  }

  
public function store(Request $request)
{
    $request->validate([
        'Vacation_Code' => 'required|string|max:255',
        'Vacation_Day'  => 'required|numeric|min:0'
    ]);

    $company = app('currentCompany');

    Vacation::create([
        'Vacation_Code' => $request->Vacation_Code,
        'Vacation_Day'  => $request->Vacation_Day,
        'company_id'    => $company->ID
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Vacaciones agregadas correctamente'
    ]);
}



public function update(Request $request, $id)
{
    $request->validate([
        'Vacation_Code' => 'required|string|max:255',
        'Vacation_Day'  => 'required|numeric|min:0'
    ]);

    $company = app('currentCompany');

    $vacation = Vacation::where('ID', $id)
        ->where('company_id', $company->ID)
        ->firstOrFail();

    $vacation->update([
        'Vacation_Code' => $request->Vacation_Code,
        'Vacation_Day'  => $request->Vacation_Day
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Vacaciones actualizadas correctamente'
    ]);
}


public function destroy($id)
{
    $company = app('currentCompany');

    $vacation = Vacation::where('ID', $id)
        ->where('company_id', $company->ID)
        ->firstOrFail();

    $vacation->delete();

    return response()->json([
        'success' => true,
        'message' => 'Vacaciones eliminadas correctamente'
    ]);
}


}
