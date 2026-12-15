<?php

namespace App\Http\Controllers\marenco\compania;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentManage extends Controller
{


  public function index()
  {
    $departmentManage = Department::paginate(10);

    return view('marenco.compania.departmentManage', compact('departmentManage'));  
  }
}
