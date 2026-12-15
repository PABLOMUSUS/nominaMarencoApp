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
}
