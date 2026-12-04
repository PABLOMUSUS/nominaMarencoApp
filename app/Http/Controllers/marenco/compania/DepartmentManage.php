<?php

namespace App\Http\Controllers\marenco\compania;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentManage extends Controller
{


  public function index()
  {
    $departmentManage = Department::paginate(10);

    return view('marenco.compania.departmentManage', compact('departmentManage'));  
  }

  public function store(Request $request)
{
    $request->validate([
        'DepartmentName' => 'required|string|max:255',
        'DepartmentDesc' => 'nullable|string',
        'Status'         => 'required|in:0,1'
    ]);

    $company = app('currentCompany');

    Department::create([
        'DepartmentName' => $request->DepartmentName,
        'DepartmentDesc' => $request->DepartmentDesc,
        'Status'         => $request->Status,
        'Created_Date'   => now(),
        'company_id'     => $company->ID
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Departamento agregado correctamente'
    ]);
}


public function update(Request $request, $id)
{
    $request->validate([
        'DepartmentName' => 'required|string|max:255',
        'DepartmentDesc' => 'nullable|string',
        'Status'         => 'required|in:0,1'
    ]);

    $company = app('currentCompany');

    $department = Department::where('ID', $id)
        ->where('company_id', $company->ID)
        ->firstOrFail();

    $department->update([
        'DepartmentName' => $request->DepartmentName,
        'DepartmentDesc' => $request->DepartmentDesc,
        'Status'         => $request->Status
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Departamento actualizado correctamente'
    ]);
}


public function destroy($id)
{
    $company = app('currentCompany');

    $department = Department::where('ID', $id)
        ->where('company_id', $company->ID)
        ->firstOrFail();

    $department->delete();

    return response()->json([
        'success' => true,
        'message' => 'Departamento eliminado correctamente'
    ]);
}



}
