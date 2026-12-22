<?php

namespace App\Http\Controllers\marenco\compania;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompanyEmailConfig;

class EmailManagement extends Controller
{


  public function index()
  {
    $emailManagement = CompanyEmailConfig::paginate(10);

    return view('marenco.compania.emailManagement', compact('emailManagement'));  
  }

  public function store(Request $request)
{
    $request->validate([
        'Company_Email' => 'required|email|max:255',
        'Company_Email_Password' => 'required|string|max:255',
        'Host_Server' => 'required|string|max:255',
    ], [
        'Company_Email.required' => 'El correo electrónico es obligatorio.',
        'Company_Email.email' => 'Ingrese un correo electrónico válido.',
        'Company_Email_Password.required' => 'La contraseña es obligatoria.',
        'Host_Server.required' => 'El servidor SMTP es obligatorio.',
    ]);

    CompanyEmailConfig::create([
        'Company_Email' => $request->Company_Email,
        'Company_Email_Password' => $request->Company_Email_Password,
        'Host_Server' => $request->Host_Server,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Configuración de correo guardada correctamente.'
    ]);
}  


public function update(Request $request, $id)
{
    $request->validate([
        'Company_Email' => 'required|email|max:255',
        'Company_Email_Password' => 'required|string|max:255',
        'Host_Server' => 'required|string|max:255',
    ], [
        'Company_Email.required' => 'El correo electrónico es obligatorio.',
        'Company_Email.email' => 'Ingrese un correo electrónico válido.',
        'Company_Email_Password.required' => 'La contraseña es obligatoria.',
        'Host_Server.required' => 'El servidor SMTP es obligatorio.',
    ]);

    $emailConfig = CompanyEmailConfig::findOrFail($id);

    $emailConfig->update([
        'Company_Email' => $request->Company_Email,
        'Company_Email_Password' => $request->Company_Email_Password,
        'Host_Server' => $request->Host_Server,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Configuración de correo actualizada correctamente.'
    ]);
}


public function destroy($id)
{
    $emailConfig = CompanyEmailConfig::findOrFail($id);

    $emailConfig->delete();

    return response()->json([
        'success' => true,
        'message' => 'Configuración de correo eliminada correctamente.'
    ]);
}

}
