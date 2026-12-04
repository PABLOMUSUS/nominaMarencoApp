<?php

namespace App\Http\Controllers\marenco\compania;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LoginDetail;

class UserManagement extends Controller
{


  public function index()
  {

     $userManagement = LoginDetail::where('Account_Type', '!=', 'Employee')
        ->orderBy('ID', 'DESC')
        ->get();

    return view('marenco.compania.userManagement', compact('userManagement'));  
  }
}
