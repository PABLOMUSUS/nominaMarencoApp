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
}
