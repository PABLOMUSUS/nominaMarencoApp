<?php

namespace App\Http\Controllers\marenco\nomina;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Earning;

class ManagePayroll extends Controller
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
      
    return view('marenco.nomina.managePayroll', compact('employees'));  
  }


public function getPeriods($employee)
{
    $months = DB::table('earning')
        ->where('Emp_ID', $employee)
        ->selectRaw('YEAR(Dates) as year, MONTH(Dates) as month')
        ->distinct()
        ->orderByDesc('year')
        ->orderByDesc('month')
        ->get();

    $dates = collect();

    foreach ($months as $item) {

        $month = Carbon::create($item->year, $item->month, 1);

        $periods = [
            [
                'start' => $month->copy()->startOfMonth(),
                'end' => $month->copy()->day(15),
                'type' => 'First Half'
            ],
            [
                'start' => $month->copy()->day(16),
                'end' => $month->copy()->endOfMonth(),
                'type' => 'Second Half'
            ],
            [
                'start' => $month->copy()->startOfMonth(),
                'end' => $month->copy()->endOfMonth(),
                'type' => 'Monthly'
            ]
        ];

        foreach ($periods as $period) {

            $start = $period['start']->format('Y-m-d');
            $end = $period['end']->format('Y-m-d');

            $exists = DB::table('earning')
                ->where('Emp_ID', $employee)
                ->whereBetween('Dates', [$start, $end])
                ->exists();

            if ($exists) {
                $dates->push([
                    'Dates' => $start,
                    'EndDate' => $end,
                    'Type' => $period['type'],
                    'Label' => $period['type'] . ' - ' .
                        $period['start']->format('d/m/Y') . ' al ' .
                        $period['end']->format('d/m/Y')
                ]);
            }
        }
    }

    return response()->json($dates);
}


public function getDateFilters(Request $request)
{
    $query = DB::table('earning')
        ->where('Emp_ID', $request->EmployeeID);

    if ($request->filled('Year')) {
        $query->whereYear('Dates', $request->Year);
    }

    if ($request->filled('Month')) {
        $query->whereMonth('Dates', $request->Month);
    }

    $data = $query
        ->selectRaw('
            YEAR(Dates) as year,
            MONTH(Dates) as month
        ')
        ->distinct()
        ->orderByDesc('year')
        ->orderByDesc('month')
        ->get();

    return response()->json($data);
}



public function search(Request $request)
{
    /*
    |--------------------------------------------------------------------------
    | 1. Validar filtros
    |--------------------------------------------------------------------------
    */

    $request->validate([
        'EmployeeID' => 'nullable|string',
        'Dates'      => 'nullable|date|required_with:EndDate',
        'EndDate'    => 'nullable|date|after_or_equal:Dates|required_with:Dates',
    ]);

    $employeeID = $request->EmployeeID;
    $startDate = $request->Dates;
    $endDate = $request->EndDate;

    /*
    |--------------------------------------------------------------------------
    | 2. Consulta principal
    |--------------------------------------------------------------------------
    */

    $query = DB::table('earning')
        ->join('employee', 'earning.Emp_ID', '=', 'employee.Emp_ID')
        ->leftJoin(
            'social_security',
            'employee.SocialSecurity',
            '=',
            'social_security.ID'
        )
        ->leftJoin(
            'association',
            'employee.Association',
            '=',
            'association.ID'
        )
        ->whereIn('earning.Status', [
            'Active',
            'Lock',
            'Inactive'
        ])
        ->select(
            'earning.*',
            'employee.Employee_id',
            'employee.Firstname',
            'employee.Lastname',
            'employee.Department',
            'employee.Salary',
            'employee.SocialSecurity',
            'employee.Association',
            'social_security.Rate as SocialRate',
            'association.Association_rate as AssociationRate'
        );

    /*
    |--------------------------------------------------------------------------
    | 3. Total de registros antes de aplicar los filtros
    |--------------------------------------------------------------------------
    */

    $recordsTotal = (clone $query)->count('earning.ID');

    /*
    |--------------------------------------------------------------------------
    | 4. Aplicar filtros opcionales
    |--------------------------------------------------------------------------
    */

    if (!empty($employeeID)) {

        $query->where('earning.Emp_ID', $employeeID);

    }

    if (!empty($startDate) && !empty($endDate)) {

        $query->whereBetween('earning.Dates', [
            $startDate,
            $endDate
        ]);

    }

    /*
    |--------------------------------------------------------------------------
    | 5. Total de registros filtrados
    |--------------------------------------------------------------------------
    */

    $recordsFiltered = (clone $query)->count('earning.ID');

    /*
    |--------------------------------------------------------------------------
    | 6. Calcular totales de todos los registros filtrados
    |--------------------------------------------------------------------------
    |
    | Estos totales no dependen de la página actual de DataTables.
    |
    */

   $totalsQuery = clone $query;

$totals = $totalsQuery
    ->reorder()
    ->select([])
    ->selectRaw('
        COALESCE(SUM(earning.Allowance * earning.Exchange_Rate), 0) as Allowance,

        COALESCE(SUM(earning.OtherEarning * earning.Exchange_Rate), 0) as OtherEarning,

        COALESCE(SUM(earning.GrossSalary), 0) as GrossSalary,

        COALESCE(SUM(
            earning.GrossSalary * COALESCE(social_security.Rate, 0) / 100
        ), 0) as SocialSecurity,

        COALESCE(SUM(
            earning.GrossSalary * COALESCE(association.Association_rate, 0) / 100
        ), 0) as Association,

        COALESCE(SUM(earning.Tax), 0) as Tax,

        COALESCE(SUM(earning.Loan), 0) as Loan,

        COALESCE(SUM(earning.Assessment), 0) as Assessment,

        COALESCE(SUM(earning.OtherDeduction), 0) as OtherDeduction,

        COALESCE(SUM(
            ABS(earning.Loan) +
            ABS(earning.Assessment) +
            ABS(earning.OtherDeduction) +
            ABS(earning.GrossSalary * COALESCE(social_security.Rate, 0) / 100) +
            ABS(earning.GrossSalary * COALESCE(association.Association_rate, 0) / 100) +
            ABS(earning.Tax)
        ), 0) as TotalDeduction
    ')
    ->first();

    /*
    |--------------------------------------------------------------------------
    | 7. Paginación de DataTables
    |--------------------------------------------------------------------------
    */

    $start = (int) $request->input('start', 0);

    $length = (int) $request->input('length', 10);

    $resultsQuery = clone $query;

    $resultsQuery->orderByDesc('earning.Emp_ID')
        ->orderByDesc('earning.ID');

    if ($length != -1) {

        $resultsQuery->offset($start)
            ->limit($length);

    }

    $results = $resultsQuery->get();

    /*
    |--------------------------------------------------------------------------
    | 8. Procesar registros
    |--------------------------------------------------------------------------
    */

    $data = [];

    $employeeEarningIds = [];

    foreach ($results as $rs) {

        $id = $rs->ID;

        $employeeEarningIds[] = $id;

        $status = $rs->Status;

        /*
        |--------------------------------------------------------------------------
        | Datos del empleado y nómina
        |--------------------------------------------------------------------------
        */

        $salary = (float) $rs->Salary;

        $paymenttype = (int) $rs->PaymentType;

        $extra1s = (float) $rs->ExtraHour1;
        $extra2s = (float) $rs->ExtraHour2;

        $ordinarys = (float) $rs->Ordinary;

        $bonuss = (float) $rs->Bonus;
        $comissions = (float) $rs->Comission;

        $allowances = (float) $rs->Allowance;
        $otherearnings = (float) $rs->OtherEarning;

        $loanamounts = (float) $rs->Loan;
        $assessment = (float) $rs->Assessment;
        $otherdeduction = (float) $rs->OtherDeduction;

        $tax = (float) $rs->Tax;

        $formats = (float) $rs->Exchange_Rate;

        $grosssalary = (float) $rs->GrossSalary;

        $basicsalarys = (float) $rs->BasicSalary;

        /*
        |--------------------------------------------------------------------------
        | Conversión de moneda
        |--------------------------------------------------------------------------
        */

        $bonus = $bonuss * $formats;

        $comission = $comissions * $formats;

        $allowance = $allowances * $formats;

        $otherearning = $otherearnings * $formats;

        $extra1 = $extra1s * $formats;

        $extra2 = $extra2s * $formats;

        $ordinary = $ordinarys * $formats;

        $ordinaryss = abs($ordinary);

        /*
        |--------------------------------------------------------------------------
        | Salario básico
        |--------------------------------------------------------------------------
        */

        $basicsalary = 0;

        if ($paymenttype == 15 || $paymenttype == 30) {

            $basicsalary = $basicsalarys * $formats;

        } elseif ($paymenttype == 7) {

            $basicsalary = $basicsalarys;

        }

        /*
        |--------------------------------------------------------------------------
        | Horas extras
        |--------------------------------------------------------------------------
        */

        $extra1ans = 0;
        $extra2ans = 0;
        $totalordinary = 0;

        if ($paymenttype == 30 || $paymenttype == 15) {

            $extra1ans = ($salary / 30 / 8) * 1.5 * $extra1;

            $extra2ans = ($salary / 30 / 8) * 2.0 * $extra2;

            $totalordinary = ($basicsalarys / $paymenttype) * $ordinaryss;

        } elseif ($paymenttype == 7) {

            $extra1ans = ($basicsalary / 48) * 1.5 * $extra1s;

            $extra2ans = ($basicsalary / 48) * 2.0 * $extra2s;

            $ordinary = abs($ordinarys);

            $totalordinary = ($basicsalary / 6) * $ordinary;

        }

        /*
        |--------------------------------------------------------------------------
        | Seguridad social y asociación
        |--------------------------------------------------------------------------
        */

        $sos_rate = (float) ($rs->SocialRate ?? 0);

        $aso_rate = (float) ($rs->AssociationRate ?? 0);

        $totalsos = $grosssalary * $sos_rate / 100;

        $totalaso = $grosssalary * $aso_rate / 100;

        /*
        |--------------------------------------------------------------------------
        | Deducciones y salario neto
        |--------------------------------------------------------------------------
        */

        $deduction =
            abs($loanamounts) +
            abs($assessment) +
            abs($otherdeduction) +
            abs($totalsos) +
            abs($totalaso) +
            abs($tax);

        $netpay = $grosssalary - $deduction;

        /*
        |--------------------------------------------------------------------------
        | Estado de nómina
        |--------------------------------------------------------------------------
        */

        if ($status == 'Active') {

            $statusLabel = '<span class="badge bg-label-success">Nómina activa</span>';

        } elseif ($status == 'Lock') {

            $statusLabel = '<span class="badge bg-label-warning">Nómina bloqueada</span>';

        } else {

            $statusLabel = '<span class="badge bg-label-danger">Empleado inactivo</span>';

        }

        /*
        |--------------------------------------------------------------------------
        | Botón de eliminación según permisos
        |--------------------------------------------------------------------------
        */

        $actionsMode = '';

        if (in_array(session('account_type'), ['Admin', 'Operator'])) {

            $actionsMode = '
                <button type="button"
                    class="btn btn-info employee_payroll_delete"
                    data-id="' . e($id) . '">
                    Eliminar
                </button>
            ';

        }

        /*
        |--------------------------------------------------------------------------
        | Selección para envío de comprobantes
        |--------------------------------------------------------------------------
        */

        $checkbox = '
            <input type="checkbox"
                name="selector"
                class="delete_all_emp_data"
                value="' . e($rs->Emp_ID) . '">
            ' . e($rs->Emp_ID) . '
            ' . $statusLabel;

        /*
        |--------------------------------------------------------------------------
        | Construir fila
        |--------------------------------------------------------------------------
        */

        $data[] = [

            $checkbox,

            e($rs->Firstname . ' ' . $rs->Lastname),

            e($rs->Department),

            number_format($basicsalary, 2),

            number_format($extra1ans, 2) . ' (' . $extra1s . ')',

            number_format($extra2ans, 2) . ' (' . $extra2s . ')',

            number_format($totalordinary, 2) . ' (' . $ordinarys . ')',

            number_format($bonus, 2),

            number_format($comission, 2),

            number_format($allowance, 2),

            number_format($otherearning, 2),

            number_format($grosssalary, 2),

            number_format($totalsos, 2),

            number_format($totalaso, 2),

            number_format($tax, 2),

            number_format($loanamounts, 2),

            number_format($assessment, 2),

            number_format($otherdeduction, 2),

            number_format($deduction, 2),

            number_format($netpay, 2),

            $rs->Dates,

            $actionsMode

        ];

    }

    /*
    |--------------------------------------------------------------------------
    | 9. Respuesta DataTables
    |--------------------------------------------------------------------------
    */

    return response()->json([

        'draw' => (int) $request->input('draw'),

        'recordsTotal' => $recordsTotal,

        'recordsFiltered' => $recordsFiltered,

        'data' => $data,

        'totals' => [

            'Allowance' => (float) $totals->Allowance,

            'OtherEarning' => (float) $totals->OtherEarning,

            'GrossSalary' => (float) $totals->GrossSalary,

            'SocialSecurity' => (float) $totals->SocialSecurity,

            'Association' => (float) $totals->Association,

            'Tax' => (float) $totals->Tax,

            'Loan' => (float) $totals->Loan,

            'Assessment' => (float) $totals->Assessment,

            'OtherDeduction' => (float) $totals->OtherDeduction,

            'TotalDeduction' => (float) $totals->TotalDeduction

        ],

        'earningIds' => $employeeEarningIds,

        'massEmail' => !empty($startDate) || !empty($employeeID)

    ]);
}


}
