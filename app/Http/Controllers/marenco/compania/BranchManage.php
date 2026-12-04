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
}
