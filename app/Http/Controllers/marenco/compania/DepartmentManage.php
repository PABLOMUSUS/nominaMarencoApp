<?php

namespace App\Http\Controllers\marenco\compania;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;  
use App\Models\Department;

class DepartmentManage extends Controller
{


  public function index()
  {
    $departmentManage = Department::paginate(10);

    return view('marenco.compania.departmentManage', compact('departmentManage'));  
  }

  /* GUARDAR DEPARTAMENTO */

    public function store(Request $request)
    {
        $request->validate([

            'DepartmentName' => 'required|string|max:255',
            'DepartmentDesc' => 'nullable|string|max:500',
            'Status' => 'required|in:Active,Banned'

        ]);

        $department = Department::create([

            'DepartmentName' => $request->DepartmentName,
            'DepartmentDesc' => $request->DepartmentDesc,
            'Status' => $request->Status,
            'Created_Date' => Carbon::now()

        ]);

        return response()->json([

            'success' => true,
            'message' => 'Departamento registrado correctamente.'

        ]);
    }


    /* ACTUALIZAR DEPARTAMENTO */

    public function update(Request $request, $id)
    {
        $request->validate([

            'DepartmentName' => 'required|string|max:255',
            'DepartmentDesc' => 'nullable|string|max:500',
            'Status' => 'required|in:Active,Banned'

        ]);

        $department = Department::findOrFail($id);

        $department->update([

            'DepartmentName' => $request->DepartmentName,
            'DepartmentDesc' => $request->DepartmentDesc,
            'Status' => $request->Status

        ]);

        return response()->json([

            'success' => true,
            'message' => 'Departamento actualizado correctamente.'

        ]);
    }


    /* ELIMINAR DEPARTAMENTO */

    public function destroy($id)
    {
        $department = Department::findOrFail($id);

        $department->delete();

        return response()->json([

            'success' => true,
            'message' => 'Departamento eliminado correctamente.'

        ]);
    }

}
