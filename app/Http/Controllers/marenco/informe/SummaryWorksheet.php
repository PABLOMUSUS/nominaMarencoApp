<?php

namespace App\Http\Controllers\marenco\informe;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Earning;

class SummaryWorksheet extends Controller
{

  /*
    |--------------------------------------------------------------------------
    | VISTA PRINCIPAL
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        // Empleados activos que tienen registros de nómina activos.
        // Ambas consultas respetan BelongsToCompany.

        $employeeIds = Earning::query()
            ->where('Status', 'Active')
            ->select('Emp_ID')
            ->distinct();

        $employees = Employee::query()
            ->where('Status', 'Active')
            ->whereIn('Emp_ID', $employeeIds)
            ->orderBy('Firstname')
            ->orderBy('Lastname')
            ->get([
                'Emp_ID',
                'Employee_id',
                'Firstname',
                'Lastname'
            ]);

        // Años disponibles
        $years = Earning::query()
            ->selectRaw('YEAR(Dates) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        // Último registro de nómina disponible hasta la fecha actual
        $lastEarning = Earning::query()
            ->whereDate('Dates', '<=', now()->toDateString())
            ->orderByDesc('Dates')
            ->orderByDesc('ID')
            ->first();

        $defaultYear = null;
        $defaultMonth = null;

        if ($lastEarning) {

            $lastDate = Carbon::parse($lastEarning->Dates);

            $defaultYear = $lastDate->year;

            $defaultMonth = $lastDate->month;

        }

        return view('marenco.informe.summaryWorksheet', compact(
            'employees',
            'years',
            'defaultYear',
            'defaultMonth'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | MESES DISPONIBLES POR AÑO
    |--------------------------------------------------------------------------
    */

    public function getMonths(Request $request)
    {
        $request->validate([
            'year' => ['required', 'integer', 'digits:4']
        ]);

        $months = Earning::query()
            ->whereYear('Dates', $request->year)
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
                    ->translatedFormat('F')
            ];

        });

        return response()->json($result);
    }


    /*
    |--------------------------------------------------------------------------
    | CONSULTA Y RESUMEN DE NÓMINA
    |--------------------------------------------------------------------------
    */

    public function data(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. CONSULTA BASE
        |--------------------------------------------------------------------------
        */

        $baseQuery = Earning::query()
            ->whereHas('employee');

        /*
        |--------------------------------------------------------------------------
        | 2. FILTROS
        |--------------------------------------------------------------------------
        */

        $query = clone $baseQuery;

        // Año
        if ($request->filled('year')) {

            $query->whereYear(
                'Dates',
                $request->input('year')
            );

        }

        // Mes
        if ($request->filled('month')) {

            $query->whereMonth(
                'Dates',
                $request->input('month')
            );

        }

        // Empleado
        if ($request->filled('employee_id')) {

            $query->where(
                'Emp_ID',
                $request->input('employee_id')
            );

        }

        /*
        |--------------------------------------------------------------------------
        | 3. CONTADORES PARA DATATABLES
        |--------------------------------------------------------------------------
        */

        $recordsTotal = (clone $baseQuery)->count();

        $recordsFiltered = (clone $query)->count();

        /*
        |--------------------------------------------------------------------------
        | 4. PAGINACIÓN
        |--------------------------------------------------------------------------
        */

        $start = max(
            0,
            (int) $request->input('start', 0)
        );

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
                'employee.association'
            ])
            ->orderByDesc('ID')
            ->skip($start)
            ->take($length)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 6. PROCESAR RESULTADOS
        |--------------------------------------------------------------------------
        */

        $data = [];

        foreach ($earnings as $earning) {

            $employee = $earning->employee;

            if (!$employee) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | DATOS DEL EMPLEADO
            |--------------------------------------------------------------------------
            */

            $empId = $earning->Emp_ID;

            $status = $earning->Status;

            $salary = (float) $employee->Salary;

            $socialSecurity = $employee->socialSecurity;

            $association = $employee->association;

            $tax = (float) $earning->Tax;

            /*
            |--------------------------------------------------------------------------
            | DATOS DE NÓMINA
            |--------------------------------------------------------------------------
            */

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
            | 9. HORAS EXTRAS Y ORDINARIO
            |--------------------------------------------------------------------------
            */

            $extra1ans = 0;

            $extra2ans = 0;

            $totalordinary = 0;

            if ($paymentType == 30 || $paymentType == 15) {

                $extra1ans = $salary / 30 / 8 * 1.5 * $extra1;

                $extra2ans = $salary / 30 / 8 * 2.0 * $extra2;

                $totalordinary = $basicsalarys / $paymentType
                    * abs($ordinary);

            } elseif ($paymentType == 7) {

                $extra1ans = $basicsalary / 48 * 1.5 * $extra1s;

                $extra2ans = $basicsalary / 48 * 2.0 * $extra2s;

                $totalordinary = $basicsalary / 6
                    * abs($ordinarys);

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
            | 12. DEDUCCIONES Y SALARIO NETO
            |--------------------------------------------------------------------------
            */

            $deduction = abs($loanamounts)
                + abs($assessment)
                + abs($otherdeduction)
                + abs($totalsos)
                + abs($totalaso)
                + abs($tax);

            $netpay = $grosssalary - $deduction;

            /*
            |--------------------------------------------------------------------------
            | 13. ESTADO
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
            | 15. CONSTRUIR FILA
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
        | 16. RESPUESTA JSON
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