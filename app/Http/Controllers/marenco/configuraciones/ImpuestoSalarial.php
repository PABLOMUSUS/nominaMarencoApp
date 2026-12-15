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
}
