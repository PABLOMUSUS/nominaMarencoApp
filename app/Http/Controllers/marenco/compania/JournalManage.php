<?php

namespace App\Http\Controllers\marenco\compania;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JournalReport;

class JournalManage extends Controller
{


  public function index()
  {
    $journalManage = JournalReport::all();

    return view('marenco.compania.journalManage', compact('journalManage'));  
  }

  /* GUARDAR CUENTA CONTABLE */

    public function store(Request $request)
    {
        $request->validate([

            'Accounting_Code' => 'required|string|max:50',
            'Account_Description' => 'required|string|max:255'

        ]);

        JournalReport::create([

            'Accounting_Code' => $request->Accounting_Code,
            'Account_Description' => $request->Account_Description

        ]);

        return response()->json([

            'success' => true,
            'message' => 'Cuenta contable registrada correctamente.'

        ]);
    }


    /* ACTUALIZAR CUENTA CONTABLE */

    public function update(Request $request, $id)
    {
        $request->validate([

            'Accounting_Code' => 'required|string|max:50',
            'Account_Description' => 'required|string|max:255'

        ]);

        $journalReport = JournalReport::findOrFail($id);

        $journalReport->update([

            'Accounting_Code' => $request->Accounting_Code,
            'Account_Description' => $request->Account_Description

        ]);

        return response()->json([

            'success' => true,
            'message' => 'Cuenta contable actualizada correctamente.'

        ]);
    }


    /* ELIMINAR CUENTA CONTABLE */

    public function destroy($id)
    {
        $journalReport = JournalReport::findOrFail($id);

        $journalReport->delete();

        return response()->json([

            'success' => true,
            'message' => 'Cuenta contable eliminada correctamente.'

        ]);
    }


}
