<?php

namespace App\Http\Controllers\marenco\contrato;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

use App\Models\Employee;
use App\Models\Earning;
use App\Models\EmployeeAvailableVac;
use App\Models\EmployeeVacation;

class EmployeeCompletion extends Controller
{
    public function index()
    {
        // Obtener empleados que tienen registros de ingresos
        $employeeIds = Earning::select('Emp_ID')
            ->distinct()
            ->pluck('Emp_ID');

        // Obtener empleados activos
        $employees = Employee::whereIn('Emp_ID', $employeeIds)
            ->where('Status', 'Active')
            ->orderBy('Firstname')
            ->get();

        return view(
            'marenco.contrato.employeeCompletion',
            compact('employees')
        );
    }


    public function search(Request $request)
    {
        $request->validate([

            'employeeid' => 'required',

            'employee_endingdate' => 'required|date',

            'employee_rights' => 'required|in:Right,No,Decision'

        ]);

        $employeeId = $request->employeeid;

        $endingDate = Carbon::parse($request->employee_endingdate);

        $employeeRights = $request->employee_rights;


        // =====================================
        // 1. INFORMACION DEL EMPLEADO
        // =====================================

        $employee = Employee::where('Emp_ID', $employeeId)
            ->where('Status', 'Active')
            ->first();

        if (!$employee) {

            return response()->json([
                'error' => 'Empleado no encontrado.'
            ], 404);

        }

        $empId = $employee->Emp_ID;

        $firstName = $employee->Firstname;

        $lastName = $employee->Lastname;

        $department = $employee->Department;

        $hireDate = $employee->HireDate;

        $paymentType = (int) $employee->PaymentType;

        $vacation = (float) $employee->Vacation;


        // =====================================
        // 2. VALIDAR TIPO DE PAGO
        // =====================================

        switch ($paymentType) {

            case 30:
                $limit6 = 6;
                $limit12 = 12;
                break;

            case 15:
                $limit6 = 12;
                $limit12 = 24;
                break;

            case 7:
                $limit6 = 24;
                $limit12 = 52;
                break;

            default:

                return response()->json([
                    'error' => 'El tipo de pago del empleado no es válido.'
                ], 422);

        }


        // =====================================
        // 3. OBTENER SALARIO BASE
        // =====================================

        $lastEarning = Earning::where('Emp_ID', $empId)
            ->whereDate('Dates', '<=', $endingDate->toDateString())
            ->orderBy('Dates', 'DESC')
            ->orderBy('ID', 'DESC')
            ->first();

        if (!$lastEarning) {

            return response()->json([
                'error' => 'El empleado no tiene registros de ingresos.'
            ], 404);

        }

        $basicSalary = (float) $lastEarning->BasicSalary;

        if ($basicSalary <= 0) {

            return response()->json([
                'error' => 'El salario base del empleado no es válido.'
            ], 422);

        }

        // Calcular salario diario
        $amountPerDay = $basicSalary / $paymentType;

        $days = (int) $endingDate->day;

        $currentMonth = $amountPerDay * $days;


        // =====================================
        // 4. VERIFICAR SI EXISTE INGRESO
        //    EN EL MES DE FINALIZACION
        // =====================================

        $dayCompare = Earning::where('Emp_ID', $empId)
            ->whereYear('Dates', $endingDate->year)
            ->whereMonth('Dates', $endingDate->month)
            ->whereDate('Dates', '<=', $endingDate->toDateString())
            ->exists();

        // =====================================
        // 5. CALCULAR ULTIMOS 6 MESES
        // =====================================

        $earnings6 = Earning::where('Emp_ID', $empId)
            ->whereDate('Dates', '<=', $endingDate->toDateString())
            ->orderBy('Dates', 'DESC')
            ->orderBy('ID', 'DESC')
            ->limit($limit6)
            ->get();

        if ($earnings6->isEmpty()) {

            return response()->json([
                'error' => 'No existen registros para calcular el promedio de 6 meses.'
            ], 404);

        }

        $netPay6 = 0;

        $totalWorkDays6 = 0;

        foreach ($earnings6 as $earning) {

            $netPay6 += (float) $earning->GrossSalary;

            $totalWorkDays6 += $paymentType;

        }

        $total6Month = $netPay6;

        if (!$dayCompare) {

            $total6Month += $currentMonth;

        }

        $total6Average = $totalWorkDays6 > 0
            ? $total6Month / $totalWorkDays6
            : 0;


        // =====================================
        // 6. OBTENER INGRESOS DE LOS ULTIMOS
        //    12 MESES DESDE DICIEMBRE
        // =====================================

        $startDate = Carbon::create(
            $endingDate->year - 1,
            12,
            1
        )->startOfDay();

        $earnings12 = Earning::where('Emp_ID', $empId)
            ->whereBetween('Dates', [
                $startDate->toDateString(),
                $endingDate->toDateString()
            ])
            ->orderBy('Dates', 'DESC')
            ->orderBy('ID', 'DESC')
            ->limit($limit12)
            ->get();

        if ($earnings12->isEmpty()) {

            return response()->json([
                'error' => 'No existen registros para calcular los últimos 12 meses.'
            ], 404);

        }

        $numberOfMonths = $earnings12->count();

        $totalWorkDays12 = $numberOfMonths * $paymentType;

        $netPay12 = 0;

        foreach ($earnings12 as $earning) {

            $netPay12 += (float) $earning->GrossSalary;

        }

        $total12 = $netPay12;

        $totalWorkDays12Final = $totalWorkDays12;

        if (!$dayCompare) {

            $total12 += $currentMonth;

            $totalWorkDays12Final += $days;

        }

        $totalDailyAverage12 = $totalWorkDays12Final > 0
            ? $total12 / $totalWorkDays12Final
            : 0;


        // =====================================
        // 7. OBTENER TASA DE CAMBIO
        // =====================================

        $exchangeRate = (float) $lastEarning->Exchange_Rate;

        if ($exchangeRate <= 0) {

            return response()->json([
                'error' => 'La tasa de cambio del empleado no es válida.'
            ], 422);

        }


        // =====================================
        // 8. CALCULAR ULTIMO DICIEMBRE
        // =====================================

        $lastDecember = Earning::where('Emp_ID', $empId)
            ->whereBetween('Dates', [
                $startDate->toDateString(),
                $endingDate->toDateString()
            ])
            ->sum('GrossSalary');

        if (!$dayCompare) {

            $lastDecember += $currentMonth;

        }

        $aguinaldo = $lastDecember / 12;


        
// =====================================
// 9. CALCULAR VACACIONES
// =====================================

// Días solicitados
$daysAsked = (float) EmployeeVacation::where('Emp_ID', $empId)
    ->sum('Days_Asked');

// Días disponibles registrados
$availableValues = (float) EmployeeAvailableVac::where('Emp_ID', $empId)
    ->sum('Value');

// Saldo registrado
$availableDays = $availableValues - $daysAsked;


// =====================================
// VACACIONES ACUMULADAS POR ANTIGÜEDAD
// =====================================

$hireDateCarbon = Carbon::parse($hireDate);

$monthsWorked = $hireDateCarbon->diffInDays($endingDate) / 30;

$totalVacationPerMonth = $vacation / 12;

// Vacaciones acumuladas
$totalDays = $monthsWorked * $totalVacationPerMonth;

// Restar días solicitados
$finalDays = $totalDays - $daysAsked;

$totalVacations = abs($finalDays);


        // =====================================
        // 10. PROMEDIO DIARIO
        // =====================================

        if ($earnings6->count() > 6) {

            $dailyAverage = $totalDailyAverage12 / $exchangeRate;

        } else {

            $dailyAverage = $total6Average / $exchangeRate;

        }

        $vacationAmount = $totalDays * $dailyAverage;


        // =====================================
        // 11. INFORMACION PARA LA VISTA
        // =====================================

        $periodFrom = $earnings12->last()->Dates;

        $periodTo = $earnings12->first()->Dates;

        $employeeData = [

            'empId' => $empId,

            'firstName' => $firstName,

            'lastName' => $lastName,

            'department' => $department,

            'hireDate' => $hireDate,

            'endingDate' => $endingDate->toDateString(),

            'employeeRights' => $employeeRights,

            'paymentType' => $paymentType,

            'earnings12' => $earnings12,

            'total6Month' => $total6Month,

            'totalWorkDays6' => $totalWorkDays6,

            'totalWorkDays12' => $totalWorkDays12Final,

            'totalDailyAverage12' => $totalDailyAverage12,

            'total6Average' => $total6Average,

            'total12' => $total12,

            'netPay12' => $netPay12,

            'currentMonth' => $currentMonth,

            'days' => $days,

            'dayCompare' => $dayCompare,

            'exchangeRate' => $exchangeRate,

            'aguinaldo' => $aguinaldo / $exchangeRate,

            'vacationAmount' => $vacationAmount,

            'totalDays' => $totalDays,

            'daysAsked' => $daysAsked,

            'availableDays' => $availableDays,

            'totalVacations' => $totalVacations,

            'dailyAverage' => $dailyAverage,

            'periodFrom' => $periodFrom,

            'periodTo' => $periodTo,

        ];


        return view(
            'marenco.contrato.employeeCompletionReport',
            $employeeData
        );

    }
}
