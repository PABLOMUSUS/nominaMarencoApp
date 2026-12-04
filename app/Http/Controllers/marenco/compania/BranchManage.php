<?php

namespace App\Http\Controllers\marenco\compania;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;

class BranchManage extends Controller
{


  public function index()
  {
    $branchManage = Branch::paginate(10);

    return view('marenco.compania.branchManage', compact('branchManage'));  
  }


  public function store(Request $request)
    {
        $request->validate([
            'BranchName'    => 'required|string|max:255',
            'BranchAddress' => 'nullable|string|max:500',
            'BranchPhone1'  => 'nullable|string|max:30',
            'BranchPhone2'  => 'nullable|string|max:30',
            'BranchEmail'   => 'nullable|email|max:255',
            'Status'        => 'required|in:0,1'
        ]);

        $company = app('currentCompany');

        Branch::create([
            'BranchName'    => $request->BranchName,
            'BranchAddress' => $request->BranchAddress,
            'BranchPhone1'  => $request->BranchPhone1,
            'BranchPhone2'  => $request->BranchPhone2,
            'BranchEmail'   => $request->BranchEmail,
            'Status'        => $request->Status,
            'company_id'    => $company->ID
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sucursal agregada correctamente'
        ]);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'BranchName'    => 'required|string|max:255',
            'BranchAddress' => 'nullable|string|max:500',
            'BranchPhone1'  => 'nullable|string|max:30',
            'BranchPhone2'  => 'nullable|string|max:30',
            'BranchEmail'   => 'nullable|email|max:255',
            'Status'        => 'required|in:0,1'
        ]);

        $company = app('currentCompany');

        $branch = Branch::where('ID', $id)
            ->where('company_id', $company->ID)
            ->firstOrFail();

        $branch->update([
            'BranchName'    => $request->BranchName,
            'BranchAddress' => $request->BranchAddress,
            'BranchPhone1'  => $request->BranchPhone1,
            'BranchPhone2'  => $request->BranchPhone2,
            'BranchEmail'   => $request->BranchEmail,
            'Status'        => $request->Status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sucursal actualizada correctamente'
        ]);
    }


    public function destroy($id)
    {
        $company = app('currentCompany');

        $branch = Branch::where('ID', $id)
            ->where('company_id', $company->ID)
            ->firstOrFail();

        $branch->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sucursal eliminada correctamente'
        ]);
    }
    
}
