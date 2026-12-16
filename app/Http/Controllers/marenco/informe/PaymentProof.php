<?php

namespace App\Http\Controllers\marenco\informe;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

use App\Models\Employee;
use App\Models\Earning;
use App\Models\Currency;
use App\Models\SocialSecurity;
use App\Models\Association;
use App\Models\Company;

class PaymentProof extends Controller
{
    public function index()
    {
        $employeeIds = Earning::where('Status', 'Active')
            ->select('Emp_ID')
            ->distinct()
            ->pluck('Emp_ID');

        $employees = Employee::whereIn('Emp_ID', $employeeIds)
            ->where('Status', 'Active')
            ->orderBy('Firstname')
            ->get();

        return view(
            'marenco.informe.paymentProof',
            compact('employees')
        );
    }


    // Obtener años disponibles
    public function getYears()
    {
        $years = Earning::where('Status', 'Active')
            ->selectRaw('YEAR(Dates) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return response()->json($years);
    }


    // Obtener meses disponibles para el año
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

        return response()->json($months);
    }


    // Obtener períodos reales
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


    // Generar comprobante de pago
    public function search(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'period' => 'required|string'
        ]);

        // Separar las fechas
        $dates = explode('|', $request->period);

        if (count($dates) !== 2) {

            return response()->json([
                'error' => 'El período seleccionado no es válido.'
            ], 422);
        }

        try {

            $from = Carbon::createFromFormat('Y-m-d', $dates[0])
                ->format('Y-m-d');

            $end = Carbon::createFromFormat('Y-m-d', $dates[1])
                ->format('Y-m-d');

        } catch (\Exception $e) {

            return response()->json([
                'error' => 'Las fechas seleccionadas no son válidas.'
            ], 422);
        }

        // Buscar empleado activo
        $employee = Employee::where('Emp_ID', $request->employee_id)
            ->where('Status', 'Active')
            ->first();

        if (!$employee) {

            return response()->json([
                'error' => 'Empleado no encontrado.'
            ], 404);
        }

        // Buscar registro exacto del empleado y período
        $earning = Earning::where('Emp_ID', $employee->Emp_ID)
            ->where('Dates', $from)
            ->where('EndDate', $end)
            ->where('Status', 'Active')
            ->orderByDesc('ID')
            ->first();

        if (!$earning) {

            return response()->json([
                'error' => 'No existe un comprobante para el empleado y período seleccionado.'
            ], 404);
        }

        // Información del empleado
        $empId = $employee->Emp_ID;

        $employeeInternalId = $employee->Employee_id;

        $firstName = $employee->Firstname;

        $lastName = $employee->Lastname;

        $salary = (float) $employee->Salary;

        $currency = Currency::find($employee->Currency);

        if (!$currency) {

            return response()->json([
                'error' => 'No se encontró la moneda del empleado.'
            ], 404);
        }

        // Información de moneda
        $currencyName = $currency->Name;

        $currencySymbol = $currency->Curreny;

        $currencyFormat = $currency->Format;

        $formatView = $currencyFormat == 'Foreign Currency'
            ? 'U$'
            : '';

        // Tipo de nómina
        $paymentType = (int) $employee->PaymentType;

        $paymentTypeView = match ($paymentType) {
            30 => 'Monthly',
            15 => 'Semi-Monthly',
            7  => 'Weekly',
            default => 'Unknown'
        };

        // Datos de ingresos
        $tax = (float) $earning->Tax;

        $extra1 = (float) $earning->ExtraHour1;

        $extra2 = (float) $earning->ExtraHour2;

        $ordinary = (float) $earning->Ordinary;

        $bonus = (float) $earning->Bonus;

        $commission = (float) $earning->Comission;

        $allowance = (float) $earning->Allowance;

        $otherEarning = (float) $earning->OtherEarning;

        $loan = (float) $earning->Loan;

        $assessment = (float) $earning->Assessment;

        $otherDeduction = (float) $earning->OtherDeduction;

        $exchangeRate = (float) $earning->Exchange_Rate;

        $grossSalary = (float) $earning->GrossSalary;

        $basicSalary = (float) $earning->BasicSalary;

        if ($exchangeRate <= 0) {

            return response()->json([
                'error' => 'La tasa de cambio del período no es válida.'
            ], 422);
        }

        // Seguridad social
        $socialSecurity = SocialSecurity::find(
            $employee->SocialSecurity
        );

        $socialSecurityRate = $socialSecurity
            ? (float) $socialSecurity->Rate
            : 0;

        $totalSocialSecurity =
            $grossSalary * $socialSecurityRate / 100;


        // Asociación
        $association = Association::find(
            $employee->Association
        );

        $associationRate = $association
            ? (float) $association->Association_rate
            : 0;

        $totalAssociation =
            $grossSalary * $associationRate / 100;


        // Calcular horas extras y días ordinarios
        if ($paymentType == 30 || $paymentType == 15) {

            $extra1Amount =
                $salary / 30 / 8 * 1.5 * $extra1;

            $extra2Amount =
                $salary / 30 / 8 * 2.0 * $extra2;

            $totalOrdinary =
                $basicSalary / $paymentType * $ordinary;

        } elseif ($paymentType == 7) {

            $extra1Amount =
                $basicSalary / 48 * 1.5 * $extra1;

            $extra2Amount =
                $basicSalary / 48 * 2.0 * $extra2;

            $totalOrdinary =
                $basicSalary / 6 * $ordinary;

        } else {

            return response()->json([
                'error' => 'El tipo de pago del empleado no es válido.'
            ], 422);
        }


        // Total de deducciones
        $totalDeduction =
            $tax +
            $otherDeduction +
            $assessment +
            $totalSocialSecurity +
            $totalAssociation +
            $loan;


        // Salario neto
        $netPay = $grossSalary - $totalDeduction;


        // Conversión de moneda
        $grossSalaryView = $grossSalary / $exchangeRate;

        $totalDeductionView = $totalDeduction / $exchangeRate;

        $netPayView = $netPay / $exchangeRate;


        // Empresa
        $company = Company::first();

        if (!$company) {

            return response()->json([
                'error' => 'No se encontró la empresa seleccionada.'
            ], 404);
        }

        // Variables para la vista
        $data = [
            'employee' => $employee,
            'earning' => $earning,

            'empId' => $empId,
            'employeeInternalId' => $employeeInternalId,

            'firstName' => $firstName,
            'lastName' => $lastName,

            'from' => $from,
            'end' => $end,

            'paymentTypeView' => $paymentTypeView,

            'currencyName' => $currencyName,
            'currencySymbol' => $currencySymbol,
            'currencyFormat' => $currencyFormat,
            'formatView' => $formatView,

            'basicSalary' => $basicSalary,

            'extra1' => $extra1,
            'extra2' => $extra2,

            'extra1Amount' => $extra1Amount,
            'extra2Amount' => $extra2Amount,

            'bonus' => $bonus,
            'commission' => $commission,
            'allowance' => $allowance,
            'otherEarning' => $otherEarning,

            'ordinary' => $ordinary,
            'totalOrdinary' => $totalOrdinary,

            'tax' => $tax,
            'loan' => $loan,
            'assessment' => $assessment,
            'otherDeduction' => $otherDeduction,

            'socialSecurityRate' => $socialSecurityRate,
            'totalSocialSecurity' => $totalSocialSecurity,

            'associationRate' => $associationRate,
            'totalAssociation' => $totalAssociation,

            'grossSalaryView' => $grossSalaryView,
            'totalDeductionView' => $totalDeductionView,
            'netPayView' => $netPayView,

            'company' => $company
        ];

        return view(
            'marenco.informe.paymentProofReport',
            $data
        );
    }
}