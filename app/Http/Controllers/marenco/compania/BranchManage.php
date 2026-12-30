<?php

namespace App\Http\Controllers\marenco\compania;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;  
use App\Models\Branch;

class BranchManage extends Controller
{


  public function index()
  {
    $branchManage = Branch::paginate(10);

    return view('marenco.compania.branchManage', compact('branchManage'));  
  }


  /* GUARDAR SUCURSAL */
    public function store(Request $request)
    {
        $request->validate([
            'BranchName' => 'required|string|max:255',
            'BranchAddress' => 'required|string|max:255',
            'BranchPhone1' => 'required|string|max:30',
            'BranchPhone2' => 'nullable|string|max:30',
            'BranchEmail' => 'required|email|max:255',
            'Status' => 'required|in:Active,Banned'
        ]);

        $branch = Branch::create([
            'BranchName' => $request->BranchName,
            'BranchAddress' => $request->BranchAddress,
            'BranchPhone1' => $request->BranchPhone1,
            'BranchPhone2' => $request->BranchPhone2,
            'BranchEmail' => $request->BranchEmail,
            'Status' => $request->Status,
            'Created_Date' => Carbon::now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sucursal registrada correctamente.'
        ]);
    }


    /* ACTUALIZAR SUCURSAL */
    public function update(Request $request, $id)
    {
        $request->validate([
            'BranchName' => 'required|string|max:255',
            'BranchAddress' => 'required|string|max:255',
            'BranchPhone1' => 'required|string|max:30',
            'BranchPhone2' => 'nullable|string|max:30',
            'BranchEmail' => 'required|email|max:255',
            'Status' => 'required|in:Active,Banned'
        ]);

        $branch = Branch::findOrFail($id);

        $branch->update([
            'BranchName' => $request->BranchName,
            'BranchAddress' => $request->BranchAddress,
            'BranchPhone1' => $request->BranchPhone1,
            'BranchPhone2' => $request->BranchPhone2,
            'BranchEmail' => $request->BranchEmail,
            'Status' => $request->Status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sucursal actualizada correctamente.'
        ]);
    }


    /* ELIMINAR SUCURSAL */
    public function destroy($id)
    {
        $branch = Branch::findOrFail($id);

        $branch->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sucursal eliminada correctamente.'
        ]);
    }

}
