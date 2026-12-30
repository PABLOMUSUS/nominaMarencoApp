<?php

namespace App\Http\Controllers\marenco\informe;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\Employee;
use App\Models\Currency;
use App\Models\SocialSecurity;
use App\Models\Association;
use App\Models\Company;
use Carbon\Carbon;


class EmployeeSalaryLetter extends Controller
{


  public function index()
    {
        $employees = DB::table('earning')
            ->join('employee', 'earning.Emp_ID', '=', 'employee.Emp_ID')
            ->where('earning.Status', 'Active')
            ->where('employee.Status', 'Active')
            ->where('earning.company_id', Session::get('company_id'))
            ->where('employee.company_id', Session::get('company_id'))
            ->select(
                'employee.Emp_ID',
                'employee.Firstname',
                'employee.Lastname'
            )
            ->distinct()
            ->orderBy('employee.Firstname')
            ->get();

        return view(
            'marenco.informe.employeeSalaryLetter',
            compact('employees')
        );
    }


  // Generar constancia salarial
   public function generate(Request $request)
    {
        $request->validate([
            'employee_salary_letter_id' => 'required'
        ]);

        // EMPRESA ACTUAL
        $companyId = Session::get('company_id');
        $company = Company::where(
            'ID',
            $companyId
        )->first();

        if (!$company) {
            return response('No se encontró la empresa seleccionada.', 404);
        }

        // EMPLEADO
        $employee = Employee::where(
            'Emp_ID',
            $request->employee_salary_letter_id
        )->first();

        if (!$employee) {
            return response('Empleado no encontrado.', 404);
        }

        // DATOS DEL EMPLEADO
        $fname = $employee->Firstname;
        $lname = $employee->Lastname;
        $emp_id = $employee->Emp_ID;

        $salary = (float) $employee->Salary;
        $position = $employee->Position;
        $hiredate = $employee->HireDate;
        $city = $employee->City;

        $gender = trim($employee->Gender);

        if ($gender == 'Female') {
            $gender = 'La señora';
        } elseif ($gender == 'Male') {
            $gender = 'El señor';
        }

        // MONEDA
        $currencyData = Currency::where(
            'ID',
            $employee->Currency
        )->first();

        $current = $currencyData->Curreny ?? '';
        $currencyname = $currencyData->Name ?? '';

        // SEGURIDAD SOCIAL
        $socialSecurity = SocialSecurity::where(
            'ID',
            $employee->SocialSecurity
        )->first();

        $sos_rate = $socialSecurity->Rate ?? 0;

        $totalsos = $salary * $sos_rate / 100;

        // ASOCIACION
        $associationData = Association::where(
            'ID',
            $employee->Association
        )->first();

        $aso_rate = $associationData->Association_rate ?? 0;

        $totalaso = $salary * $aso_rate / 100;

        // CALCULO DE DEDUCCIONES
        $ded_sos_aso = $totalsos + $totalaso;

        $total = $salary - $ded_sos_aso;

        // FECHA DE CONTRATACION
        $hireDateFormatted = Carbon::parse($hiredate);

        $day = $hireDateFormatted->format('d');
        $monthName = $hireDateFormatted->translatedFormat('F');
        $year = $hireDateFormatted->format('Y');

        // FECHA ACTUAL
        $today = Carbon::now();

        // INFORMACION DE LA EMPRESA
        $company_name = $company->Company_Name;
        $company_id = $company->Company_ID;
        $company_address = $company->Company_Address;
        $company_phone = $company->Company_Phone;
        $company_logo = $company->Logo;
        $company_web = $company->Company_Website;

        $signatory = $company->Company_Sign_Name;
        $signatureposition = $company->Company_Sign_Position;

        // GENERAR CONSTANCIA
        return view(
            'marenco.informe.salary-letter',
            compact(
                'fname',
                'lname',
                'emp_id',
                'salary',
                'position',
                'city',
                'gender',
                'current',
                'currencyname',
                'sos_rate',
                'totalsos',
                'aso_rate',
                'totalaso',
                'total',
                'day',
                'monthName',
                'year',
                'today',
                'company_name',
                'company_id',
                'company_address',
                'company_phone',
                'company_logo',
                'company_web',
                'signatory',
                'signatureposition'
            )
        )->render();
    }


}
