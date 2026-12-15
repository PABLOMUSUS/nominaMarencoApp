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
use App\Models\SocialSecurity;
use App\Models\Association;
use App\Models\Currency;

class SalaryReport extends Controller
{


    public function index(Request $request)
{
    // Obtener años disponibles
$years = Earning::query()
    ->selectRaw('YEAR(Dates) as year')
    ->whereNotNull('Dates')
    ->distinct()
    ->orderByDesc('year')
    ->pluck('year');

// Obtener año seleccionado o el más reciente
$year = $request->get('year');

if ($year && !preg_match('/^\d{4}$/', $year)) {
    abort(422, 'Invalid year selected.');
}

$year = $year ? (int) $year : $years->first();

// Validar que el año tenga información
if ($year && !$years->contains($year)) {
    abort(404, 'Selected year not found.');
}

// Obtener meses disponibles para el año seleccionado
$months = collect();

if ($year) {

    $months = Earning::query()
        ->selectRaw('MONTH(Dates) as month')
        ->whereYear('Dates', $year)
        ->distinct()
        ->orderByDesc('month')
        ->pluck('month');
}

// Obtener mes seleccionado o el más reciente del año
$month = $request->get('month');

if ($month && !preg_match('/^(0?[1-9]|1[0-2])$/', $month)) {
    abort(422, 'Invalid month selected.');
}

$month = $month ? (int) $month : $months->first();

// Validar que el mes exista para ese año
if ($month && !$months->contains($month)) {
    abort(404, 'Selected month not found.');
}

    // Consultar salarios agrupados por empleado
    $earnings = Earning::query()

        ->select('Emp_ID')

        ->selectRaw('SUM(GrossSalary) as TotalGrossSalary')

        ->selectRaw('SUM(
            CASE
                WHEN Exchange_Rate > 0
                THEN GrossSalary / Exchange_Rate
                ELSE 0
            END
        ) as ConvertedGrossSalary')

        ->selectRaw('MIN(Dates) as FirstDate')

        ->selectRaw('MAX(EndDate) as LastDate')

        ->selectRaw('MAX(Status) as PayrollStatus')

        ->when($year && $month, function ($query) use ($year, $month) {

            $query->whereYear('Dates', $year)
                  ->whereMonth('Dates', $month);

        })

        ->groupBy('Emp_ID')
        ->orderBy('Emp_ID')
        ->get();

    // Obtener empleados
    $employeeIds = $earnings->pluck('Emp_ID')->unique();

    $employees = Employee::query()
        ->whereIn('Emp_ID', $employeeIds)
        ->get()
        ->keyBy('Emp_ID');

    // Obtener catálogos
    $socialIds = $employees->pluck('SocialSecurity')->filter()->unique();
    $associationIds = $employees->pluck('Association')->filter()->unique();
    $currencyIds = $employees->pluck('Currency')->filter()->unique();

    $socialSecurities = SocialSecurity::whereIn('ID', $socialIds)
        ->get()
        ->keyBy('ID');

    $associations = Association::whereIn('ID', $associationIds)
        ->get()
        ->keyBy('ID');

    $currencies = Currency::whereIn('ID', $currencyIds)
        ->get()
        ->keyBy('ID');

    // Construir reporte
    $employeeSalaryReport = $earnings->map(function ($earning) use (
        $employees,
        $socialSecurities,
        $associations,
        $currencies
    ) {

        $employee = $employees->get($earning->Emp_ID);

        if (!$employee) {
            return null;
        }

        $social = $socialSecurities->get($employee->SocialSecurity);
        $association = $associations->get($employee->Association);
        $currency = $currencies->get($employee->Currency);

        $statusLabel = match ($earning->PayrollStatus) {

    'Active' => '<span class="badge bg-success">Nómina activa</span>',

    'Lock' => '<span class="badge bg-warning">Nómina bloqueada</span>',

    'Inactive' => '<span class="badge bg-danger">Empleado inactivo</span>',

    default => '<span class="badge bg-secondary">'
        . e($earning->PayrollStatus) .
        '</span>',
};


$viewButton = "
        <ul class='nav nav-pills nav-pill-toolbar nav-justified'>
            <li class='nav-item'>
                <a class='nav-link active view_emp_details'
                   href='#'
                   id='{$employee->Employee_id}'>
                   View {$employee->Emp_ID}
                </a>
            </li>
        </ul>
    ";

        return (object) [

            'ViewButton' => $viewButton,

            'EmployeeID' => $employee->Employee_id,

            'FullName' => $employee->Firstname . ' ' . $employee->Lastname,

            'SocialSecurity' => $social->Rate ?? 0,

            'Association' => $association->Association_rate ?? 0,

            'Currency' => $currency->Curreny ?? '',

            'GrossSalary' => (float) $earning->ConvertedGrossSalary,

            'Date' => Carbon::parse($earning->FirstDate)->locale('es')->translatedFormat('F'),

            'StatusLabel' => $statusLabel,

        ];

    })->filter()->values();

    return view(
        'marenco.informe.salaryReport',
        compact(
            'years',
            'year',
            'months',
            'month',
            'employeeSalaryReport'
        )
    );
}

  
}