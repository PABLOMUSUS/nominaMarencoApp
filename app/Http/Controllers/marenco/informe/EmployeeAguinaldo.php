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

class EmployeeAguinaldo extends Controller
{

public function index()
    {
        // Empleados que tienen registros de ingresos activos
        $employeeIds = Earning::where('Status', 'Active')
            ->select('Emp_ID')
            ->distinct()
            ->pluck('Emp_ID');

        // Obtener empleados activos de la empresa seleccionada
        $employees = Employee::whereIn('Emp_ID', $employeeIds)
            ->where('Status', 'Active')
            ->orderBy('Firstname')
            ->get();

        return view('marenco.informe.employeeAguinaldo', compact('employees'));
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


        // EMPRESA ACTUAL
        $companyId = Session::get('company_id');

        // Obtener tipo de pago
        $paymentType = (int) $employee->PaymentType;

        // Determinar cantidad de períodos
        switch ($paymentType) {

            case 30:
                $limit = 12;
                break;

            case 15:
                $limit = 24;
                break;

            case 7:
                $limit = 52;
                break;

            default:
                return response()->json([
                    'error' => 'El tipo de pago del empleado no es válido.'
                ], 422);
        }

        // Período: desde el 1 de diciembre del año anterior
        $startDate = Carbon::now()
            ->subYear()
            ->month(12)
            ->startOfMonth();

        $endDate = Carbon::now();

        // Obtener los ingresos del empleado
        $earnings = Earning::where('Emp_ID', $employeeId)
            ->where('Status', 'Active')
            ->where('company_id',$companyId)
            ->whereBetween('Dates', [
                $startDate->toDateString(),
                $endDate->toDateString()
            ])
            ->orderBy('Dates', 'DESC')
            ->limit($limit)
            ->get();

        if ($earnings->isEmpty()) {
            return response()->json([
                'error' => 'El empleado no tiene registros de ingresos para calcular el aguinaldo.'
            ], 404);
        }

        // Información del empleado
        $empId = $employee->Emp_ID;
        $employeeIdInternal = $employee->Employee_id;

        $firstName = $employee->Firstname;
        $lastName = $employee->Lastname;

        $currency = $employee->Currency;

        // Calcular total de ingresos
        $totalSum = 0;

        foreach ($earnings as $earning) {

            $exchangeRate = (float) $earning->Exchange_Rate;

            if ($exchangeRate <= 0) {
                return response()->json([
                    'error' => 'Existe un registro de ingresos con una tasa de cambio inválida.'
                ], 422);
            }

            $grossSalary = (float) $earning->GrossSalary;

            $netPay = $grossSalary / $exchangeRate;

            $totalSum += $netPay;
        }

        // Promedio para calcular el aguinaldo
        $bonusToPay = $totalSum / 12;

        // Obtener fecha inicial de diciembre dentro del período
        $firstDecember = Earning::where('Emp_ID', $employeeId)
            ->where('Status', 'Active')
            ->where('company_id',$companyId)
            ->whereYear('Dates', $startDate->year)
            ->whereMonth('Dates', 12)
            ->orderBy('Dates', 'ASC')
            ->first();

        // Primer registro de diciembre; si no existe, usar el más antiguo
        $periodFrom = $firstDecember
            ? $firstDecember->Dates
            : $earnings->last()->Dates;

        // Último registro de ingresos
        $lastEarning = $earnings->first();

        $periodTo = $lastEarning->Dates;
        $endDatePayroll = $lastEarning->EndDate;

        // EMPRESA ACTUAL
        //$companyId = Session::get('company_id');
        $company = Company::where(
            'ID',
            $companyId
        )->first();


        if (!$company) {
            return response('No se encontró la empresa seleccionada.', 404);
        }

        $companyName = $company->Company_Name;


        // Si tienes el nombre de la empresa en otro lugar,
        // puedes sustituir esta variable por el correspondiente.
        $companyId = $company->Company_ID;

        return view(
            'marenco.informe.aguinaldo',
            compact(
                'earnings',
                'empId',
                'employeeIdInternal',
                'firstName',
                'lastName',
                'currency',
                'totalSum',
                'bonusToPay',
                'periodFrom',
                'periodTo',
                'endDatePayroll',
                'companyName',
                'companyId'
            )
        );
    }

}