<?php

namespace App\Http\Controllers\marenco\configuraciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Currency;

class Moneda extends Controller
{

  public Currency $moneda;

  public function index()
  {
    $monedas = Currency::paginate(10);

    return view('marenco.configuraciones.moneda', compact('monedas'));  
  }


  
public function store(Request $request)
{
    $request->validate([
        'Curreny' => 'required|string|max:255',
        'Format'  => 'required|string|max:255',
        'Name'    => 'required|string|max:255',
        'Status'  => 'required|in:0,1'
    ]);

    $company = app('currentCompany');

    Currency::create([
        'Curreny'    => $request->Curreny,
        'Format'     => $request->Format,
        'Name'       => $request->Name,
        'Status'     => $request->Status,
        'company_id' => $company->ID
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Moneda agregada correctamente'
    ]);
}


  
public function update(Request $request, $id)
{
    $request->validate([
        'Curreny' => 'required|string|max:255',
        'Format'  => 'required|string|max:255',
        'Name'    => 'required|string|max:255',
        'Status'  => 'required|in:Inactive,Active'
    ]);

    $company = app('currentCompany');

    $currency = Currency::where('ID', $id)
        ->where('company_id', $company->ID)
        ->firstOrFail();

    $currency->update([
        'Curreny' => $request->Curreny,
        'Format'  => $request->Format,
        'Name'    => $request->Name,
        'Status'  => $request->Status
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Moneda actualizada correctamente'
    ]);
}



public function destroy($id)
{
    $company = app('currentCompany');

    $currency = Currency::where('ID', $id)
        ->where('company_id', $company->ID)
        ->firstOrFail();

    $currency->delete();

    return response()->json([
        'success' => true,
        'message' => 'Moneda eliminada correctamente'
    ]);
}


}
