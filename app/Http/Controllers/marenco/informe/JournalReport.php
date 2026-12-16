<?php

namespace App\Http\Controllers\marenco\informe;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Earning;
use App\Models\Employee;
use Carbon\Carbon;

class JournalReport extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Vista principal
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        // Obtener años que tienen nóminas activas
        $years = Earning::where('Status', 'Active')
            ->selectRaw('YEAR(Dates) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view(
            'marenco.informe.journalReport',
            compact('years')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Obtener meses según el año seleccionado
    |--------------------------------------------------------------------------
    */

    public function getMonths(Request $request)
    {
        $request->validate([
            'year' => 'required|integer|min:2000|max:2100'
        ]);

        $months = Earning::where('Status', 'Active')
            ->whereYear('Dates', $request->year)
            ->selectRaw('MONTH(Dates) as month')
            ->distinct()
            ->orderBy('month')
            ->pluck('month');

        $monthNames = [
            1  => 'Enero',
            2  => 'Febrero',
            3  => 'Marzo',
            4  => 'Abril',
            5  => 'Mayo',
            6  => 'Junio',
            7  => 'Julio',
            8  => 'Agosto',
            9  => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre'
        ];

        $result = [];

        foreach ($months as $month) {

            $result[] = [
                'id' => $month,
                'name' => $monthNames[$month]
            ];
        }

        return response()->json($result);
    }


    /*
    |--------------------------------------------------------------------------
    | Obtener períodos según año y mes
    |--------------------------------------------------------------------------
    */

    

public function getPeriods(Request $request)
{
    $request->validate([
        'year' => 'required|integer|min:2000|max:2100',
        'month' => 'required|integer|min:1|max:12'
    ]);

    $periods = Earning::where('Status', 'Active')
        ->whereYear('Dates', $request->year)
        ->whereMonth('Dates', $request->month)
        ->select('Dates', 'EndDate')
        ->distinct()
        ->orderBy('Dates')
        ->orderBy('EndDate')
        ->get();

    $result = [];

    foreach ($periods as $period) {

        $result[] = [
            'id' => $period->Dates . '|' . $period->EndDate,
            'start_date' => $period->Dates,
            'end_date' => $period->EndDate
        ];
    }

    return response()->json($result);
}




    /*
    |--------------------------------------------------------------------------
    | Generar reporte contable
    |--------------------------------------------------------------------------
    */

    public function search(Request $request)
    {
       $request->validate([
        'date_range_journal' => 'required|string'
    ]);

    // Separar las fechas seleccionadas
    $dates = explode('|', $request->date_range_journal);

    if (count($dates) !== 2) {

        return response()->json([
            'error' => 'El período seleccionado no es válido.'
        ], 422);
    }

    $date = $dates[0];

    $endDate = $dates[1];

    // Validar formato de fechas
    try {

        $date = \Carbon\Carbon::createFromFormat('Y-m-d', $date)
            ->format('Y-m-d');

        $endDate = \Carbon\Carbon::createFromFormat('Y-m-d', $endDate)
            ->format('Y-m-d');

    } catch (\Exception $e) {

        return response()->json([
            'error' => 'Las fechas del período no son válidas.'
        ], 422);
    }

    // Verificar que exista el período exacto
    $periodExists = Earning::where('Dates', $date)
        ->where('EndDate', $endDate)
        ->where('Status', 'Active')
        ->exists();

    if (!$periodExists) {

        return response()->json([
            'error' => 'No se encontró el período de nómina seleccionado.'
        ], 404);
    }

    // Obtener exclusivamente los registros de ese período
    $earnings = DB::table('earning as e')

        ->join('employee as emp', 'emp.Emp_ID', '=', 'e.Emp_ID')

        ->leftJoin(
            'social_security as ss',
            'ss.ID',
            '=',
            'emp.SocialSecurity'
        )

        ->leftJoin(
            'association as a',
            'a.ID',
            '=',
            'emp.Association'
        )

        ->where('e.Dates', $date)
        ->where('e.EndDate', $endDate)
        ->where('e.Status', 'Active')
        ->where('emp.Status', 'Active')

        ->select(
            'e.*',
            'emp.PaymentType as EmployeePaymentType',
            'emp.Salary as EmployeeSalary',
            'ss.Rate as SocialSecurityRate',
            'a.Association_rate as AssociationRate'
        )

        ->get();

    if ($earnings->isEmpty()) {

        return response()->json([
            'error' => 'No se encontraron ingresos para este período.'
        ], 404);
    }


        /*
        |--------------------------------------------------------------------------
        | Inicializar acumuladores
        |--------------------------------------------------------------------------
        */

        $basicSalaryFinal = 0;
        $bonusFinal = 0;
        $commissionFinal = 0;
        $allowanceFinal = 0;
        $otherEarningFinal = 0;

        $extra1Final = 0;
        $extra2Final = 0;
        $ordinaryFinal = 0;

        $loanFinal = 0;
        $assessmentFinal = 0;
        $otherDeductionFinal = 0;

        $associationFinal = 0;
        $socialSecurityFinal = 0;
        $taxFinal = 0;

        $grossSalaryFinal = 0;


        /*
        |--------------------------------------------------------------------------
        | Procesar nómina
        |--------------------------------------------------------------------------
        */

        foreach ($earnings as $earning) {

            $exchangeRate = (float) $earning->Exchange_Rate;

            if ($exchangeRate <= 0) {

                return response()->json([
                    'error' => 'Existe un registro con una tasa de cambio inválida.'
                ], 422);
            }


            // Valores originales
            $tax = (float) $earning->Tax;

            $extra1s = (float) $earning->ExtraHour1;
            $extra2s = (float) $earning->ExtraHour2;

            $ordinarys = (float) $earning->Ordinary;

            $bonus = (float) $earning->Bonus * $exchangeRate;

            $commission = (float) $earning->Comission * $exchangeRate;

            $allowance = (float) $earning->Allowance * $exchangeRate;

            $otherEarning = (float) $earning->OtherEarning * $exchangeRate;

            $extra1 = $extra1s * $exchangeRate;
            $extra2 = $extra2s * $exchangeRate;

            $ordinary = $ordinarys * $exchangeRate;


            $loan = (float) $earning->Loan;

            $assessment = (float) $earning->Assessment;

            $otherDeduction = (float) $earning->OtherDeduction;

            $grossSalary = (float) $earning->GrossSalary;

            $basicSalaryOriginal = (float) $earning->BasicSalary;


            // Datos del empleado
            $paymentType = (int) $earning->EmployeePaymentType;

            $salary = (float) $earning->EmployeeSalary;


            /*
            |--------------------------------------------------------------------------
            | Salario básico
            |--------------------------------------------------------------------------
            */

            if ($paymentType == 15 || $paymentType == 30) {

                $basicSalary = $basicSalaryOriginal * $exchangeRate;

            } elseif ($paymentType == 7) {

                $basicSalary = $basicSalaryOriginal;

            } else {

                return response()->json([
                    'error' => 'Existe un empleado con tipo de pago inválido.'
                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | Horas extras y días ordinarios
            |--------------------------------------------------------------------------
            */

            if ($paymentType == 30 || $paymentType == 15) {

                $extra1Amount = $salary / 30 / 8 * 1.5 * $extra1;

                $extra2Amount = $salary / 30 / 8 * 2.0 * $extra2;

                $totalOrdinary = $basicSalaryOriginal / $paymentType * abs($ordinary);

            } elseif ($paymentType == 7) {

                $extra1Amount = $basicSalary / 48 * 1.5 * $extra1s;

                $extra2Amount = $basicSalary / 48 * 2.0 * $extra2s;

                $totalOrdinary = $basicSalary / 6 * abs($ordinarys);
            }


            /*
            |--------------------------------------------------------------------------
            | Seguridad social
            |--------------------------------------------------------------------------
            */

            $socialRate = (float) ($earning->SocialSecurityRate ?? 0);

            $totalSocialSecurity = $grossSalary * $socialRate / 100;


            /*
            |--------------------------------------------------------------------------
            | Asociación
            |--------------------------------------------------------------------------
            */

            $associationRate = (float) ($earning->AssociationRate ?? 0);

            $totalAssociation = $grossSalary * $associationRate / 100;


            /*
            |--------------------------------------------------------------------------
            | Acumuladores de ingresos
            |--------------------------------------------------------------------------
            */

            $basicSalaryFinal += $basicSalary;

            $bonusFinal += $bonus;

            $commissionFinal += $commission;

            $allowanceFinal += $allowance;

            // Conserva el signo original de OtherEarning
            $otherEarningFinal += $otherEarning;

            $extra1Final += $extra1Amount;

            $extra2Final += $extra2Amount;

            $ordinaryFinal += $totalOrdinary;


            /*
            |--------------------------------------------------------------------------
            | Acumuladores de deducciones
            |--------------------------------------------------------------------------
            */

            $loanFinal += $loan;

            $assessmentFinal += $assessment;

            $otherDeductionFinal += $otherDeduction;

            $associationFinal += $totalAssociation;

            $socialSecurityFinal += $totalSocialSecurity;

            $taxFinal += $tax;

            $grossSalaryFinal += $grossSalary;

        }


        /*
        |--------------------------------------------------------------------------
        | Calcular deducciones y salario neto
        |--------------------------------------------------------------------------
        */

        $totalDeduction =

            $loanFinal
            + $assessmentFinal
            + $otherDeductionFinal
            + $socialSecurityFinal
            + $associationFinal
            + $taxFinal;


        $netPay = $grossSalaryFinal - $totalDeduction;


        /*
        |--------------------------------------------------------------------------
        | Valores contables
        |--------------------------------------------------------------------------
        */

        $accountAmounts = [

            $basicSalaryFinal,
            $bonusFinal,
            $commissionFinal,
            $allowanceFinal,
            $otherEarningFinal,
            $extra1Final,
            $extra2Final,
            $ordinaryFinal,

            $loanFinal,
            $assessmentFinal,
            $otherDeductionFinal,
            $associationFinal,
            $socialSecurityFinal,
            $taxFinal,
            $netPay

        ];


        /*
        |--------------------------------------------------------------------------
        | Obtener cuentas contables
        |--------------------------------------------------------------------------
        */

        $accounts = DB::table('journal_report')

            ->whereIn('ID', range(1, 15))

            ->orderBy('ID')

            ->get();


        if ($accounts->count() != 15) {

            return response()->json([
                'error' => 'No se encontraron las 15 cuentas contables del reporte.'
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | Construir reporte
        |--------------------------------------------------------------------------
        */

        $journalRows = [];

        $totalDebit = 0;

        $totalCredit = 0;


        foreach ($accounts as $index => $account) {

            $amount = $accountAmounts[$index];

            $debit = $account->ID <= 8 ? $amount : 0;

            $credit = $account->ID > 8 ? $amount : 0;


            $totalDebit += $debit;

            $totalCredit += $credit;


            $journalRows[] = [

                'accounting_code' => $account->Accounting_Code,

                'accounting_name' => $account->Account_Description,

                'debit' => $debit,

                'credit' => $credit

            ];

        }


        /*
        |--------------------------------------------------------------------------
        | Retornar vista parcial
        |--------------------------------------------------------------------------
        */

        return view(
            'marenco.informe.journalReportResult',
            compact(
                'date',
                'endDate',
                'journalRows',
                'totalDebit',
                'totalCredit'
            )
        );
    }

}