<?php

namespace App\Http\Controllers\marenco\compania;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompanyEmailConfig;

class EmailManagement extends Controller
{


  public function index()
  {
    $emailManagement = CompanyEmailConfig::paginate(10);

    return view('marenco.compania.emailManagement', compact('emailManagement'));  
  }
}
