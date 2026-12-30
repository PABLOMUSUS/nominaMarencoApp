<?php

namespace App\Http\Controllers\marenco\empleado;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Employee;


class AddEmployee extends Controller
{

 /* LISTAR EMPLEADOS Y CATALOGOS */

    public function index()
    {
        $employees = Employee::with([
            'association',
            'socialSecurity',
            'currency'
        ])->latest('ID')->get();

        $maritalStatuses = DB::table('family_tax_married')->get();

        $childrenOptions = DB::table('family_tax')->get();

        $branches = DB::table('branch')->get();

        $departments = DB::table('department')->get();

        $socialSecurities = DB::table('social_security')->get();

        $associations = DB::table('association')->get();

        $currencies = DB::table('currency')->get();

        $vacations = DB::table('vacation')->get();

        return view('marenco.empleado.addEmployee', compact(
            'employees',
            'maritalStatuses',
            'childrenOptions',
            'branches',
            'departments',
            'socialSecurities',
            'associations',
            'currencies',
            'vacations'
        ));
    }


    /* REGISTRAR EMPLEADO */

    public function store(Request $request)
    {
        $validated = $request->validate([

            'id_number' => 'required|string|max:50',

            'name_of_employee' => 'required|string|max:150',

            'employee_lastname' => 'required|string|max:150',

            'employee_gender' => [
                'required',
                Rule::in(['Male', 'Female'])
            ],

            'countryId' => 'required|string|max:100',

            'stateId' => 'required|string|max:100',

            'employee_direction' => 'required|string|max:500',

            'type_of_license' => 'required|string|max:100',

            'civil_status' => 'required',

            'number_of_children' => 'required',

            'hiring_date' => 'required|date',

            'end_date' => 'nullable|date|after_or_equal:hiring_date',

            'email_address' => 'required|email|max:255',

            'payment_type' => [
                'required',
                Rule::in(['30', '15', '7'])
            ],

            'branch' => 'required|string|max:255',

            'department' => 'required|string|max:255',

            'position' => 'required|string|max:150',

            'social_security' => 'required|exists:social_security,ID',

            'association' => 'nullable|exists:association,ID',

            'currency' => 'required|exists:currency,ID',

            'monthly_salary' => 'required|numeric|min:0.01',

            'vacation_days' => 'required|numeric|min:0',

            'account_number' => 'required|string|max:100',

            'password' => 'required|string|min:8',

            'employee_photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'

        ]);


        // BUSCAR IMPUESTO

        $tax = DB::table('settings')
            ->where('Salary', '<=', $validated['monthly_salary'])
            ->where('Salary2', '>=', $validated['monthly_salary'])
            ->first();

        if (!$tax) {

            return response()->json([
                'success' => false,
                'message' => 'No existe configuración de impuesto para este salario.'
            ], 422);

        }


        // GENERAR ID UNICO

        do {

            $employeeId = Str::random(8);

        } while (
            Employee::where('Employee_id', $employeeId)->exists()
        );


        $imageName = null;

        try {

            DB::transaction(function () use (
                $validated,
                $request,
                $employeeId,
                $tax,
                &$imageName
            ) {

                // GUARDAR FOTOGRAFIA

                if ($request->hasFile('employee_photo')) {

                    $imageName = $request->file('employee_photo')
                        ->store('employee_photo', 'public');

                    $imageName = basename($imageName);

                }


                // CREAR EMPLEADO

                $employee = Employee::create([

                    'Employee_id' => $employeeId,

                    'Emp_ID' => $validated['id_number'],

                    'Firstname' => $validated['name_of_employee'],

                    'Lastname' => $validated['employee_lastname'],

                    'Gender' => $validated['employee_gender'],

                    'Nationality' => $validated['countryId'],

                    'City' => $validated['stateId'],

                    'Address' => $validated['employee_direction'],

                    'License' => $validated['type_of_license'],

                    'Marital' => $validated['civil_status'],

                    'Kids' => $validated['number_of_children'],

                    'HireDate' => $validated['hiring_date'],

                    'ExitDate' => $validated['end_date'] ?? null,

                    'PaymentType' => $validated['payment_type'],

                    'SocialSecurity' => $validated['social_security'],

                    'Association' => $validated['association'] ?? null,

                    'IncomeTax' => $tax->ID,

                    'Salary' => $validated['monthly_salary'],

                    'Currency' => $validated['currency'],

                    'Branch' => $validated['branch'],

                    'Department' => $validated['department'],

                    'Position' => $validated['position'],

                    'Email' => $validated['email_address'],

                    'Image' => $imageName,

                    'Vacation' => $validated['vacation_days'],

                    'AccountNumber' => $validated['account_number'],

                    'Status' => 'Active',

                    'Created_Date' => now()->toDateString(),

                    'company_id' => auth()->user()->company_id

                ]);


                // CREAR CREDENCIALES

                $employee->loginDetail()->create([

    'Employee_id' => $employeeId,

    'Username' => $validated['id_number'],

    'Email' => $validated['email_address'],

    'Password' => Hash::make($validated['password']),

    'Account_Type' => 'Employee',

    'Status' => 'Active'

]);

            });


            return response()->json([

                'success' => true,

                'message' => 'Empleado registrado correctamente.'

            ]);


        } catch (\Throwable $e) {

            if ($imageName) {

                Storage::disk('public')->delete(
                    'employee_photo/' . $imageName
                );

            }

            report($e);

            return response()->json([

                'success' => false,

                'message' => 'No fue posible registrar el empleado.' . $e

            ], 500);

        }

    }

}