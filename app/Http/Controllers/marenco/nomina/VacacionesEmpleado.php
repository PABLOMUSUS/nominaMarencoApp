<?php

namespace App\Http\Controllers\marenco\nomina;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeeVacation;

class VacacionesEmpleado extends Controller
{

  public function index()
  {
    $query = EmployeeVacation::select(
        'employee_vacation.*',
        'employee.Employee_id'
    )
    ->selectRaw("CONCAT(employee.Firstname, ' ', employee.Lastname) AS FullName")
    ->leftJoin('employee', 'employee.Emp_ID', '=', 'employee_vacation.Emp_ID');

    $vacacionesEmpleado = $query->get();

    // Validaciones y formatos
foreach ($vacacionesEmpleado as $employee) {

    if ($employee->Status == 'Active') {
        $employee->StatusLabel = "<span class='badge bg-label-success'>Active Payroll</span>";
    } 
    else if($employee->Status == 'Lock'){
        $employee->StatusLabel = "<span class='badge bg-label-warning'>Lock Payroll</span>";
    }
    else {
        $employee->StatusLabel = "<span class='badge bg-label-danger'>Inactive Payroll</span>";
    }

    // Botón View
    $employee->ButtonAction = "
        <ul class='nav nav-pills nav-pill-toolbar nav-justified'>
            <li class='nav-item'>
                <a class='nav-link active view_emp_details'
                   href='#'
                   id='{$employee->Employee_id}'>
                   View {$employee->Emp_ID}
                </a>
            </li>
        </ul>
    ";
}

    return view('marenco.nomina.vacacionesEmpleado', compact('vacacionesEmpleado'));  
  }
}
