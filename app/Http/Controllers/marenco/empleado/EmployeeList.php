<?php

namespace App\Http\Controllers\marenco\empleado;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Employee;


class EmployeeList extends Controller
{


  public function index()
  {

    $status = request('status');
   
    $query = Employee::select(
        'employee.*',
        'currency.Curreny',
        'completion.Comments',
        'completion.Dates'
    )
    ->selectRaw("CONCAT(employee.Firstname, ' ', employee.Lastname) AS FullName")
    ->leftJoin('currency', 'employee.Currency', '=', 'currency.ID')
    ->leftJoin('completion', 'employee.Emp_ID', '=', 'completion.Emp_ID');

// Aplicar filtro por estatus
if ($status == 'Active' || $status == 'Inactive') {
    $query->where('employee.Status', $status);
}

$employeeList = $query->get();

// Validaciones y formatos
foreach ($employeeList as $employee) {

    if ($employee->Status == 'Active') {
        $employee->StatusLabel = "<span class='badge bg-label-success'>Active Employee</span>";
    } else {
        $employee->StatusLabel = "<span class='badge bg-label-danger'>Inactive Employee</span>";
    }

    // Formatear salario con dos decimales
    $employee->Salary = number_format($employee->Salary, 2);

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

    return view('marenco.empleado.employeeList', compact('employeeList', 'status'));  
  }


  public function employeeDetails(Request $request)
    {
        $employee = DB::table('employee')
            ->leftJoin('currency', 'employee.Currency', '=', 'currency.ID')
            ->leftJoin('social_security', 'employee.SocialSecurity', '=', 'social_security.ID')
            ->leftJoin('association', 'employee.Association', '=', 'association.ID')
            ->leftJoin('settings', 'employee.IncomeTax', '=', 'settings.ID')
            ->leftJoin('family_tax_married', 'employee.Marital', '=', 'family_tax_married.Married_Value')
            ->leftJoin('family_tax', 'employee.Kids', '=', 'family_tax.Kid_Value')

            ->where('employee.Employee_id', $request->view_emp_details)

            ->select(
                'employee.Employee_id as employee_id',
                'employee.Emp_ID as emp_id',
                'employee.Firstname as firstname',
                'employee.Lastname as lastname',
                'employee.Gender as gender',
                'employee.Nationality as country',
                'employee.City as state',
                'employee.Address as address',
                'employee.License as license',
                'family_tax_married.Married as marital_status',
                'family_tax.Kids_nos as kids',
                'employee.HireDate as start_date',
                'employee.ExitDate as end_date',
                'employee.PaymentType as payment_type',
                'social_security.Rate as social_security',
                'association.Association_rate as association',
                'settings.TaxRate as tax',
                'employee.Salary as salary_id',
                'currency.Curreny as currencies',
                'employee.Branch as branch_name',
                'employee.Department as department_name',
                'employee.Position as position',
                'employee.Email as email',
                'employee.Image as image',
                'employee.Vacation as vacation_days',
                'employee.AccountNumber as account_number',
                'employee.Status as status',
                'employee.Created_Date as created_date'
            )
            ->first();

        if (!$employee) {
            return response()->json([
                'error' => 'Employee not found'
            ], 404);
        }

        // Tipo de pago
        switch ($employee->payment_type) {
            case 30:
                $employee->payment_type = 'Monthly';
                break;

            case 15:
                $employee->payment_type = 'Semi-Monthly';
                break;

            case 7:
                $employee->payment_type = 'Weekly';
                break;
        }

        // Imagen
        if (empty($employee->image)) {
            $employee->image = asset('app-assets/images/emp_image.png');
        } else {
            $employee->image = asset('app-assets/images/employee_photo/' . $employee->image);
        }

        // Salario
        $employee->salary_id = number_format((float)$employee->salary_id, 2);

        return response()->json($employee);
    }

}
