<?php

namespace App\Http\Controllers\marenco\informe;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use App\Models\Company;
use App\Models\Earning;
use App\Models\Employee;
use App\Models\Currency;
use App\Models\SocialSecurity;
use App\Models\Association;

class RowListReport extends Controller
{

private function rowConfigurations()
    {
        return [
            'Bonus' => [
                'label' => 'Bonificación',
                'fields' => ['value', 'gross', 'net', 'date'],
            ],
            'Comission' => [
                'label' => 'Comisión',
                'fields' => ['value', 'gross', 'net', 'date'],
            ],
            'Allowance' => [
                'label' => 'Asignación',
                'fields' => ['value', 'gross', 'net', 'date'],
            ],
            'OtherEarning' => [
                'label' => 'Otros ingresos',
                'fields' => ['value', 'gross', 'net', 'date'],
            ],
            'ExtraHour1' => [
                'label' => 'Horas extras 1.5',
                'fields' => ['value', 'gross', 'net', 'date'],
            ],
            'ExtraHour2' => [
                'label' => 'Horas extras 2.0',
                'fields' => ['value', 'gross', 'net', 'date'],
            ],
            'Ordinary' => [
                'label' => 'Jornada ordinaria',
                'fields' => ['value', 'gross', 'net', 'date'],
            ],
            'Tax' => [
                'label' => 'Impuesto',
                'fields' => ['value', 'gross', 'net', 'date'],
            ],
            'GrossSalary' => [
                'label' => 'Salario bruto',
                'fields' => ['gross', 'net', 'date'],
            ],
            'FamilyTax' => [
                'label' => 'Información familiar',
                'fields' => ['marital', 'kids', 'gross', 'net', 'date'],
            ],
            'SOS' => [
                'label' => 'Seguro social',
                'fields' => ['value', 'gross', 'net', 'date'],
            ],
            'Association' => [
                'label' => 'Asociación',
                'fields' => ['value', 'gross', 'net', 'date'],
            ],
            'Loan' => [
                'label' => 'Préstamo',
                'fields' => ['value', 'gross', 'net', 'date'],
            ],
            'Assessment' => [
                'label' => 'Evaluación',
                'fields' => ['value', 'gross', 'net', 'date'],
            ],
            'OtherDeduction' => [
                'label' => 'Otras deducciones',
                'fields' => ['value', 'gross', 'net', 'date'],
            ],
        ];
    }


    public function index()
    {
        return view('marenco.informe.rowListReport');
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'date_range_from' => ['required', 'date'],
            'date_range_to' => ['required', 'date', 'after_or_equal:date_range_from'],
            'row_selected' => ['required', 'in:Bonus,Comission,Allowance,OtherEarning,ExtraHour1,ExtraHour2,Ordinary,Tax,GrossSalary,FamilyTax,SOS,Association,Loan,Assessment,OtherDeduction'],
        ]);

        $rowSelected = $validated['row_selected'];

        $rowLabels = $this->rowConfigurations();

        $earnings = Earning::query()
    ->whereBetween('Dates', [
        $validated['date_range_from'],
        $validated['date_range_to']
    ])
    ->with([
        'employee.socialSecurity',
        'employee.association',
        'employee.currency'
    ])
    ->orderByDesc('Emp_ID')
    ->get();

        $report = [];
        $totals = [
            'value' => 0,
            'marital' => 0,
            'kids' => 0,
            'gross' => 0,
            'net' => 0,
        ];

        foreach ($earnings as $earning) {

            $employee = $earning->employee;

            if (!$employee || $employee->Status != 'Active') {
                continue;
            }

            $exchangeRate = (float) $earning->Exchange_Rate;

            if ($exchangeRate <= 0) {
                continue;
            }

            $gross = (float) $earning->GrossSalary;
            $grossConverted = $gross / $exchangeRate;

            $social = (float) ($employee->socialSecurity->Rate ?? 0);    

            $association = $employee->association->Association_rate ?? 0;
            $association = (float) $association;

            $totalSocial = $gross * $social / 100;
            $totalAssociation = $gross * $association / 100;

            $tax = (float) $earning->Tax;

            $loan = (float) $earning->Loan;
            $assessment = (float) $earning->Assessment;
            $otherDeduction = (float) $earning->OtherDeduction;

            $deductions = $loan
                + $assessment
                + $otherDeduction
                + $totalSocial
                + $totalAssociation
                + $tax;

            $net = ($gross - $deductions) / $exchangeRate;

            $salary = (float) $employee->Salary;
            $paymentType = (int) $employee->PaymentType;

            $ordinary = abs((float) $earning->Ordinary);
            $extra1 = (float) $earning->ExtraHour1;
            $extra2 = (float) $earning->ExtraHour2;

            $basicSalary = in_array($paymentType, [15, 30])
                ? (float) $earning->BasicSalary * $exchangeRate
                : (float) $earning->BasicSalary;

            if (in_array($paymentType, [15, 30])) {

                $totalExtra1 = $salary / 30 / 8 * 1.5 * $extra1;
                $totalExtra2 = $salary / 30 / 8 * 2 * $extra2;

                $totalOrdinary = (float) $earning->BasicSalary
                    / $paymentType * $ordinary;

            } elseif ($paymentType == 7) {

                $totalExtra1 = $basicSalary / 48 * 1.5 * $extra1;
                $totalExtra2 = $basicSalary / 48 * 2 * $extra2;

                $totalOrdinary = $basicSalary / 6 * $ordinary;

            } else {

                $totalExtra1 = 0;
                $totalExtra2 = 0;
                $totalOrdinary = 0;
            }

            $values = [
                'Bonus' => (float) $earning->Bonus,
                'Comission' => (float) $earning->Comission,
                'Allowance' => (float) $earning->Allowance,
                'OtherEarning' => (float) $earning->OtherEarning,
                'ExtraHour1' => $extra1,
                'ExtraHour2' => $extra2,
                'Ordinary' => $totalOrdinary,
                'Tax' => $tax,
                'GrossSalary' => $grossConverted,
                'FamilyTax' => 0,
                'SOS' => $totalSocial,
                'Association' => $totalAssociation,
                'Loan' => $loan,
                'Assessment' => $assessment,
                'OtherDeduction' => $otherDeduction,
            ];

            $value = $values[$rowSelected];

            $marital = (float) $employee->Marital;
            $kids = (float) $employee->Kids;

            $currency = $employee->currency->Name ?? '';

            $report[] = [
                'EmployeeID' => $employee->Emp_ID,
                'Currency' => $currency,
                'FirstName' => $employee->Firstname,
                'LastName' => $employee->Lastname,
                'Status' => $earning->Status,
                'Value' => $value,
                'Bonus' => $value,
                'Marital' => $marital,
                'Kids' => $kids,
                'GrossSalary' => $grossConverted,
                'NetPay' => $net,
                'Ordinary' => $ordinary,
                'Date' => $earning->Dates,
            ];

            $totals['value'] += $value;
            $totals['marital'] += $marital;
            $totals['kids'] += $kids;
            $totals['gross'] += $grossConverted;
            $totals['net'] += $net;
        }

        return view('marenco.informe.rowListReport', compact(
        'report',
        'rowSelected',
        'rowLabels',
        'totals'
    ));

    }

}