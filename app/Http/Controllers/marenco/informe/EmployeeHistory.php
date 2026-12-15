<?php

namespace App\Http\Controllers\marenco\informe;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Earning;
use App\Models\Currency;

class EmployeeHistory extends Controller
{

  /**
     * Mostrar historial de nómina.
     */
    public function index()
    {
        // Empleados que tienen registros de nómina activos.
        // Los scopes multiempresa de ambos modelos se conservan.
        $employeeIds = Earning::query()
            ->where('Status', 'Active')
            ->distinct()
            ->pluck('Emp_ID');

        $employees = Employee::query()
            ->whereIn('Emp_ID', $employeeIds)
            ->where('Status', 'Active')
            ->orderBy('Firstname')
            ->get();

        // Obtener años disponibles.
        $years = Earning::query()
            ->selectRaw('YEAR(Dates) as year')
            ->distinct()
            ->whereNotNull('Dates')
            ->orderByDesc('year')
            ->pluck('year');

        // Obtener el último período disponible.
        $latestDate = Earning::query()
            ->whereNotNull('Dates')
            ->max('Dates');

        $selectedYear = $latestDate
            ? date('Y', strtotime($latestDate))
            : null;

        $selectedMonth = $latestDate
            ? date('m', strtotime($latestDate))
            : null;

        return view('marenco.informe.employeeHistory', compact(
            'employees',
            'years',
            'selectedYear',
            'selectedMonth'
        ));
    }


    /**
     * Obtener meses disponibles para un año.
     */
    public function months(Request $request)
    {
        $request->validate([
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        $months = Earning::query()
            ->selectRaw('MONTH(Dates) as month')
            ->whereYear('Dates', $request->year)
            ->whereNotNull('Dates')
            ->distinct()
            ->orderBy('month')
            ->pluck('month');

        $monthNames = [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre',
        ];

        return response()->json(
            $months->map(function ($month) use ($monthNames) {
                return [
                    'id' => str_pad($month, 2, '0', STR_PAD_LEFT),
                    'name' => $monthNames[$month],
                ];
            })->values()
        );
    }


    /**
     * Consultar historial mediante DataTables.
     */
    public function data(Request $request)
    {
        $request->validate([
            'year' => 'nullable|integer|min:2000|max:2100',
            'month' => 'nullable|integer|min:1|max:12',
            'employee_id' => 'nullable|string|max:100',
        ]);

        // Evitar cargar todo el historial sin filtros.
        if (!$request->filled('year') || !$request->filled('month')) {

            return response()->json([
                'draw' => (int) $request->input('draw'),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
            ]);
        }

        /*
         * Consulta principal.
         *
         * Se utiliza Eloquent para conservar
         * BelongsToCompany.
         */
        $query = Earning::query()
        ->with([
          'employee.currency',
      ])
            ->whereYear('Dates', $request->year)
            ->whereMonth('Dates', $request->month);

        // Filtro opcional por empleado.
        if ($request->filled('employee_id')) {
            $query->where('Emp_ID', $request->employee_id);
        }

        // Total de registros después de aplicar filtros.
        $total = (clone $query)->count();

        // Ordenamiento.
        $query->orderByDesc('ID');

        // Paginación de DataTables.
        $start = max(0, (int) $request->input('start', 0));

        $length = (int) $request->input('length', 10);

        if ($length !== -1) {
            $length = max(1, min($length, 100));
            $query->skip($start)->take($length);
        }

        $earnings = $query->get();

        $data = [];

        foreach ($earnings as $earning) {

            $employee = $earning->employee;
            $currency = $earning->employee->currency;

            if (!$employee) {
                continue;
            }


            \Log::info('Validación de relación Employee-Currency:', [
              'employee_id' => $earning->employee?->ID,
              'employee_currency' => $earning->employee?->Currency,
              'currency_table' => (new Currency())->getTable(),
              'currency_primary_key' => (new Currency())->getKeyName(),
          ]);

          $employeeCurrency = $earning->employee?->Currency;

$currencyFound = Currency::where('ID', $employeeCurrency)->first();

\Log::info('Búsqueda directa de moneda:', [
    'currency_id' => $employeeCurrency,
    'currency_found' => $currencyFound,
]);

            /*
             * Datos originales.
             */
            $paymentType = (int) $earning->PaymentType;

            $salary = (float) $earning->Salary;

            $format = (float) $earning->Exchange_Rate;

            $currencyName = $currency
                ? $currency->Curreny
                : '';


            $currencyFormat = $currency
                ? $currency->Format
                : '';

            /*
             * Salario básico.
             */
            if ($paymentType === 15) {

                $basicSalaryBase = $salary / 2;

            } elseif ($paymentType === 7) {

                // Calcular las semanas correspondientes
                // al año del registro de nómina.
                $year = date('Y', strtotime($earning->Dates));

                $weeks = (int) date(
                    'W',
                    strtotime($year . '-12-30')
                );

                $weeks = max(1, $weeks);

                $basicSalaryBase = $salary * 12 / $weeks;

            } elseif ($paymentType === 30) {

                $basicSalaryBase = $salary;

            } else {

                $basicSalaryBase = 0;
            }

            // Conversión de moneda.
            $basicSalary = $basicSalaryBase * $format;

            /*
             * Ingresos.
             */
            $bonus = (float) $earning->Bonus * $format;

            $commission = (float) $earning->Comission * $format;

            $allowance = (float) $earning->Allowance * $format;

            $otherEarning = (float) $earning->OtherEarning * $format;

            $extra1 = (float) $earning->ExtraHour1 * $format;

            $extra2 = (float) $earning->ExtraHour2 * $format;

            $ordinary = (float) $earning->Ordinary * $format;

            /*
             * Deducciones.
             */
            $loan = (float) $earning->Loan;

            $assessment = (float) $earning->Assessment;

            $otherDeduction = (float) $earning->OtherDeduction;

            $grossSalary = (float) $earning->GrossSalary;

            $netPay = (float) $earning->NetPay;

            /*
             * Estado de nómina.
             */
            switch ($earning->Status) {

                case 'Active':

                    $status = '<span class="badge bg-label-success">Nómina activa</span>';

                    break;

                case 'Lock':

                    $status = '<span class="badge bg-label-warning">Nómina bloqueada</span>';

                    break;

                case 'Inactive':

                    $status = '<span class="badge bg-label-danger">Empleado inactivo</span>';

                    break;

                default:

                    $status = '<span class="badge bg-label-secondary">'
                        . e($earning->Status)
                        . '</span>';
            }

            /*
             * Resultado.
             */
            $data[] = [

                'employee_id' => $earning->Emp_ID,

                'name' => e(
                    $employee->Firstname . ' ' . $employee->Lastname
                ),

                'bonus' => number_format($bonus, 2),

                'commission' => number_format($commission, 2),

                'allowance' => number_format($allowance, 2),

                'other_earning' => number_format($otherEarning, 2),

                'extra1' => number_format($extra1, 2),

                'extra2' => number_format($extra2, 2),

                'ordinary' => number_format($ordinary, 2),

                'loan' => number_format($loan, 2),

                'assessment' => number_format($assessment, 2),

                'gross_salary' => number_format($grossSalary, 2),

                'other_deduction' => number_format($otherDeduction, 2),

                'basic_salary' => $currencyName . ' '
                    . number_format($basicSalary, 2),

                'net_salary' => $currencyName . ' '
                    . number_format($netPay, 2),

                'date' => $earning->Dates,

                'status' => $status,

            ];
        }

        return response()->json([

            'draw' => (int) $request->input('draw'),

            'recordsTotal' => $total,

            'recordsFiltered' => $total,

            'data' => $data,

        ]);
    }


}