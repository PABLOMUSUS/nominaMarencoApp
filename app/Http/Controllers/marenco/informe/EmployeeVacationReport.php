<?php

namespace App\Http\Controllers\marenco\informe;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\Company;
use App\Models\Employee;
use App\Models\EmployeeVacation;
use App\Models\EmployeeAvailableVac;
use Carbon\Carbon;


class EmployeeVacationReport extends Controller
{

 public function index()
    {
       // Obtener únicamente los empleados que tienen
    // solicitudes de vacaciones activas

    $employeeIds = EmployeeVacation::where('Status', 'Active')
        ->select('Emp_ID')
        ->distinct()
        ->pluck('Emp_ID');

    $employees = Employee::whereIn('Emp_ID', $employeeIds)
        ->where('Status', 'Active')
        ->orderBy('Firstname')
        ->get();


        return view('marenco.informe.employeeVacationReport', compact('employees'));
    }

    
    public function search(Request $request)
    {
        $request->validate([
            'employee_id' => 'required'
        ]);

        $employeeId = $request->employee_id;

        // Buscar empleado de la empresa seleccionada
        $employee = Employee::where('Emp_ID', $employeeId)
            ->where('Status', 'Active')
            ->first();

        if (!$employee) {
            return response()->json([
                'error' => 'Empleado no encontrado'
            ], 404);
        }

        // Últimas 3 solicitudes de vacaciones
        $vacations = EmployeeVacation::where('Emp_ID', $employeeId)
            ->where('Status', 'Active')
            ->orderBy('VDates', 'DESC')
            ->limit(3)
            ->get();

        // Total de días solicitados
        $dayAsked = EmployeeVacation::where('Emp_ID', $employeeId)
            ->sum('Days_Asked');

        // Total de días disponibles
        $values = EmployeeAvailableVac::where('Emp_ID', $employeeId)
            ->sum('Value');

        // Días disponibles
        $available = $values - $dayAsked;

        // Información del empleado
        $empId = $employee->Emp_ID;
        $firstName = $employee->Firstname;
        $lastName = $employee->Lastname;
        $country = $employee->Nationality;
        $department = $employee->Department;

        // EMPRESA ACTUAL
        $companyId = Session::get('company_id');
        $company = Company::where(
            'ID',
            $companyId
        )->first();

        if (!$company) {
            return response('No se encontró la empresa seleccionada.', 404);
        }

        $companyName = $company->Company_Name;

        return view(
            'marenco.informe.vacation-report',
            compact(
                'vacations',
                'dayAsked',
                'available',
                'empId',
                'firstName',
                'lastName',
                'country',
                'department',
                'companyName'
            )
        );
    }


}