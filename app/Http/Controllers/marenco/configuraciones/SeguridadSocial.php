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
}
