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
}
