<?php

namespace App\Http\Controllers\marenco\informe;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeSalaryLetter extends Controller
{


  public function index()
  {

     $employees = DB::table('earning')
        ->join('employee', 'earning.Emp_ID', '=', 'employee.Emp_ID')
        ->where('earning.Status', 'Active')
        ->where('employee.Status', 'Active')
        ->select('employee.Emp_ID', 'employee.Firstname', 'employee.Lastname')
        ->distinct()
        ->orderBy('employee.Firstname')
        ->get();

    return view('marenco.informe.employeeSalaryLetter', compact('employees'));  
  }
}
