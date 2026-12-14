<?php

namespace App\Http\Controllers\marenco\informe;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Earning;
use App\Models\SocialSecurity;
use App\Models\Association;
use App\Models\Department;

class Worksheet extends Controller
{

  public function index()
{
    // Años disponibles de nómina
    $years = Earning::query()
        ->where('Status', 'Active')
        ->selectRaw('YEAR(Dates) as year')
        ->distinct()
        ->orderByDesc('year')
        ->pluck('year');

    // Última nómina disponible cuya fecha no sea futura
    $lastEarning = Earning::query()
        ->where('Status', 'Active')
        ->whereDate('Dates', '<=', now()->toDateString())
        ->orderByDesc('Dates')
        ->orderByDesc('ID')
        ->first();

    // Valores iniciales
    $defaultYear = null;
    $defaultMonth = null;
    $defaultPeriod = null;
    $defaultPaymentType = null;

    if ($lastEarning) {

        $lastDate = Carbon::parse($lastEarning->Dates);

        $defaultYear = $lastDate->year;

        $defaultMonth = $lastDate->month;

        $defaultPeriod = $lastEarning->Dates;

        $defaultPaymentType = $lastEarning->PaymentType;

    }

    $departments = Department::query()
        ->orderBy('DepartmentName')
        ->get();

    return view('marenco.informe.worksheet', compact(
        'years',
        'departments',
        'defaultYear',
        'defaultMonth',
        'defaultPeriod',
        'defaultPaymentType'
    ));
}


public function getDatesByYear(Request $request)
{
    $request->validate([
        'year' => ['required', 'integer', 'digits:4'],
    ]);

    $dates = Earning::query()
        ->where('Status', 'Active')
        ->whereYear('Dates', $request->year)
        ->select('Dates', 'EndDate')
        ->distinct()
        ->orderByDesc('Dates')
        ->get();

    return response()->json($dates);
}


public function getMonths(Request $request)
{
    $request->validate([
        'year' => ['required', 'integer', 'digits:4'],
        'payment_type' => ['required', 'in:7,15,30'],
    ]);

    $months = Earning::query()
        ->where('Status', 'Active')
        ->whereYear('Dates', $request->year)
        ->where('PaymentType', $request->payment_type)
        ->selectRaw('MONTH(Dates) as month')
        ->distinct()
        ->orderBy('month')
        ->pluck('month');

    $result = $months->map(function ($month) {

        return [
            'value' => $month,
            'name' => Carbon::create()
                ->month($month)
                ->locale('es')
                ->translatedFormat('F'),
        ];

    });

    return response()->json($result);
}


public function getPeriods(Request $request)
{
    $request->validate([
        'year' => ['required', 'integer', 'digits:4'],
        'month' => ['required', 'integer', 'between:1,12'],
        'payment_type' => ['required', 'in:7,15,30'],
    ]);

    $periods = Earning::query()
        ->where('Status', 'Active')
        ->whereYear('Dates', $request->year)
        ->whereMonth('Dates', $request->month)
        ->where('PaymentType', $request->payment_type)
        ->select('Dates', 'EndDate')
        ->distinct()
        ->orderByDesc('Dates')
        ->get();

    return response()->json($periods);
}


public function data(Request $request)
{
    /*
    |--------------------------------------------------------------------------
    | 1. CONSULTA BASE
    |--------------------------------------------------------------------------
    | BelongsToCompany debe aplicar automáticamente el aislamiento
    | de los registros correspondientes a la empresa actual.
    */

    $baseQuery = Earning::query();

    /*
    |--------------------------------------------------------------------------
    | 2. APLICAR FILTROS
    |--------------------------------------------------------------------------
    */

    $query = Earning::query();

    /*if (!$request->filled('filter_by_department')) {

        $query->whereIn('Status', ['Active', 'Inactive']);

    }

    // Filtro por tipo de pago
    if ($request->filled('payment_type_payroll')) {

        $query->where(
            'PaymentType',
            $request->input('payment_type_payroll')
        );

    }

    // Filtro por fecha de nómina
    if ($request->filled('date_range_payroll')) {

        $query->where(
            'Dates',
            $request->input('date_range_payroll')
        );

    }

    // Filtro por departamento
    if ($request->filled('filter_by_department')) {

        $department = $request->input('filter_by_department');

        $query->whereHas('employee', function ($employee) use ($department) {

            $employee->where('Department', $department);

        });

    }*/


    // Tipo de pago
if ($request->filled('payment_type_payroll')) {

  $query->where(
      'PaymentType',
      $request->payment_type_payroll
  );

}

// Año
if ($request->filled('Year')) {

  $query->whereYear(
      'Dates',
      $request->Year
  );

}

// Mes
if ($request->filled('Month')) {

  $query->whereMonth(
      'Dates',
      $request->Month
  );

}

// Período específico
if ($request->filled('Period')) {

  $query->whereDate(
      'Dates',
      $request->Period
  );

}

// Departamento
if ($request->filled('filter_by_department')) {

  $department = $request->filter_by_department;

  $query->whereHas('employee', function ($employee) use ($department) {

      $employee->where('Department', $department);

  });

}

    /*
    |--------------------------------------------------------------------------
    | 3. CONTAR REGISTROS ANTES DE PAGINAR
    |--------------------------------------------------------------------------
    */

    $recordsTotal = $baseQuery->count();

    $recordsFiltered = (clone $query)->count();

    /*
    |--------------------------------------------------------------------------
    | 4. PAGINACIÓN
    |--------------------------------------------------------------------------
    */

    $start = max(0, (int) $request->input('start', 0));

    $length = (int) $request->input('length', 10);

    if ($length === -1) {

        $length = 100;

    }

    $length = max(1, min($length, 100));

    /*
    |--------------------------------------------------------------------------
    | 5. OBTENER REGISTROS
    |--------------------------------------------------------------------------
    */

    $earnings = $query
        ->with([
            'employee.socialSecurity',
            'employee.association',
        ])
        ->orderByDesc('ID')
        ->skip($start)
        ->take($length)
        ->get();

    /*
    |--------------------------------------------------------------------------
    | 6. PROCESAR NÓMINA
    |--------------------------------------------------------------------------
    */

    $data = [];

    foreach ($earnings as $earning) {

        $employee = $earning->employee;

        // Evitar errores cuando no existe el empleado relacionado
        if (!$employee) {
            continue;
        }

        /*
        |--------------------------------------------------------------------------
        | DATOS DEL EMPLEADO
        |--------------------------------------------------------------------------
        */

        $id = $earning->ID;

        $empId = $earning->Emp_ID;

        $status = $earning->Status;

        $salary = (float) $employee->Salary;

        $association = $employee->association;

        $socialSecurity = $employee->socialSecurity;

        $associationId = $employee->Association;

        $socialSecurityId = $employee->SocialSecurity;

        /*
        |--------------------------------------------------------------------------
        | DATOS DE NÓMINA
        |--------------------------------------------------------------------------
        */

        $tax = (float) $earning->Tax;

        $paymentType = (int) $earning->PaymentType;

        $extra1s = (float) $earning->ExtraHour1;

        $extra2s = (float) $earning->ExtraHour2;

        $ordinarys = (float) $earning->Ordinary;

        $bonuss = (float) $earning->Bonus;

        $comissions = (float) $earning->Comission;

        $allowances = (float) $earning->Allowance;

        $otherearnings = (float) $earning->OtherEarning;

        $loanamounts = (float) $earning->Loan;

        $assessment = (float) $earning->Assessment;

        $otherdeduction = (float) $earning->OtherDeduction;

        $format = (float) $earning->Exchange_Rate;

        $grosssalary = (float) $earning->GrossSalary;

        $basicsalarys = (float) $earning->BasicSalary;

        /*
        |--------------------------------------------------------------------------
        | 7. CONVERSIÓN DE MONEDA
        |--------------------------------------------------------------------------
        */

        $bonus = $bonuss * $format;

        $comission = $comissions * $format;

        $allowance = $allowances * $format;

        $otherearning = $otherearnings * $format;

        $extra1 = $extra1s * $format;

        $extra2 = $extra2s * $format;

        $ordinary = $ordinarys * $format;

        /*
        |--------------------------------------------------------------------------
        | 8. SALARIO BÁSICO
        |--------------------------------------------------------------------------
        */

        if ($paymentType == 15 || $paymentType == 30) {

            $basicsalary = $basicsalarys * $format;

        } elseif ($paymentType == 7) {

            $basicsalary = $basicsalarys;

        } else {

            $basicsalary = 0;

        }

        /*
        |--------------------------------------------------------------------------
        | 9. HORAS EXTRAS Y SALARIO ORDINARIO
        |--------------------------------------------------------------------------
        */

        $ordinaryss = abs($ordinary);

        if ($paymentType == 30 || $paymentType == 15) {

            $extra1ans = $salary / 30 / 8 * 1.5 * $extra1;

            $extra2ans = $salary / 30 / 8 * 2.0 * $extra2;

            $totalordinary = $basicsalarys / $paymentType
                * $ordinaryss;

        } elseif ($paymentType == 7) {

            $extra1ans = $basicsalary / 48 * 1.5 * $extra1s;

            $extra2ans = $basicsalary / 48 * 2.0 * $extra2s;

            $ordinary = abs($ordinarys);

            $totalordinary = $basicsalary / 6 * $ordinary;

        } else {

            $extra1ans = 0;

            $extra2ans = 0;

            $totalordinary = 0;

        }

        /*
        |--------------------------------------------------------------------------
        | 10. SEGURIDAD SOCIAL
        |--------------------------------------------------------------------------
        */

        $sosRate = $socialSecurity
            ? (float) $socialSecurity->Rate
            : 0;

        $totalsos = $grosssalary * $sosRate / 100;

        /*
        |--------------------------------------------------------------------------
        | 11. ASOCIACIÓN
        |--------------------------------------------------------------------------
        */

        $asoRate = $association
            ? (float) $association->Association_rate
            : 0;

        $totalaso = $grosssalary * $asoRate / 100;

        /*
        |--------------------------------------------------------------------------
        | 12. TOTAL DEDUCCIONES Y SALARIO NETO
        |--------------------------------------------------------------------------
        */

        $deduction = $loanamounts
            + $assessment
            + $otherdeduction
            + $totalsos
            + $totalaso
            + $tax;

        $netpay = $grosssalary - $deduction;

        /*
        |--------------------------------------------------------------------------
        | 13. ESTADO DE NÓMINA
        |--------------------------------------------------------------------------
        */

        if ($status == 'Active') {

            $statusHtml = '<span class="badge bg-label-success">
                Nómina activa
            </span>';

        } elseif ($status == 'Lock') {

            $statusHtml = '<span class="badge bg-label-warning">
                Nómina bloqueada
            </span>';

        } elseif ($status == 'Inactive') {

            $statusHtml = '<span class="badge bg-label-danger">
                Empleado inactivo
            </span>';

        } else {

            $statusHtml = '<span class="badge bg-label-secondary">'
                .e($status).
            '</span>';

        }

        /*
        |--------------------------------------------------------------------------
        | 14. BOTÓN VER EMPLEADO
        |--------------------------------------------------------------------------
        */

        $viewButton = "<ul class='nav nav-pills nav-pill-toolbar nav-justified'>
        <li class='nav-item'>
            <a class='nav-link active view_emp_details'
               href='#'
               id='{$employee->Employee_id}'>
               View {$employee->Emp_ID}
            </a>
        </li>
    </ul>";

        /*
        |--------------------------------------------------------------------------
        | 15. RESULTADO PARA DATATABLES
        |--------------------------------------------------------------------------
        */

        $data[] = [

            'employee' => $viewButton,

            'name' => e(
                $employee->Firstname.' '.$employee->Lastname
            ),

            'department' => e($employee->Department),

            'basic_salary' => number_format($basicsalary, 2),

            'extra1' => number_format($extra1ans, 2),

            'extra2' => number_format($extra2ans, 2)
                .' ('.number_format($extra2s, 2).')',

            'ordinary' => number_format($totalordinary, 2)
                .' ('.number_format($ordinarys, 2).')',

            'bonus' => number_format($bonus, 2),

            'commission' => number_format($comission, 2),

            'allowance' => number_format($allowance, 2),

            'other_earning' => number_format($otherearning, 2),

            'gross_salary' => number_format($grosssalary, 2),

            'social_security' => number_format($totalsos, 2),

            'association' => number_format($totalaso, 2),

            'tax' => number_format($tax, 2),

            'loan' => number_format($loanamounts, 2),

            'assessment' => number_format($assessment, 2),

            'other_deduction' => number_format($otherdeduction, 2),

            'total_deduction' => number_format($deduction, 2),

            'net_salary' => number_format($netpay, 2),

            'date' => $earning->Dates,

            'actions' => $statusHtml,

        ];

    }

    /*
    |--------------------------------------------------------------------------
    | 16. RESPUESTA JSON PARA DATATABLES
    |--------------------------------------------------------------------------
    */

    return response()->json([

        'draw' => (int) $request->input('draw'),

        'recordsTotal' => $recordsTotal,

        'recordsFiltered' => $recordsFiltered,

        'data' => $data,

    ]);

}



}
