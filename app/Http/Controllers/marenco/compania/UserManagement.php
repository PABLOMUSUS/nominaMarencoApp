<?php

namespace App\Http\Controllers\marenco\compania;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LoginDetail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class UserManagement extends Controller
{


  public function index()
  {

     $userManagement = LoginDetail::where('Account_Type', '!=', 'Employee')
        ->orderBy('ID', 'DESC')
        ->get();

    return view('marenco.compania.userManagement', compact('userManagement'));  
  }


  // AGREGAR USUARIO
  public function store(Request $request)
  {
      $request->validate([
          'username' => 'required|string|max:255|unique:logindetail,Username',
          'user_email' => 'required|email|max:255|unique:logindetail,Email',
          'user_type' => 'required|in:Admin,Operator,Inquiry',
          'user_password' => 'required|string|min:3',
          'user_status' => 'required|in:Active,Banned',
      ], [
          'username.required' => 'El nombre de usuario es obligatorio.',
          'username.unique' => 'Este nombre de usuario ya está registrado.',

          'user_email.required' => 'El correo electrónico es obligatorio.',
          'user_email.email' => 'El correo electrónico no es válido.',
          'user_email.unique' => 'Este correo ya está registrado.',

          'user_type.required' => 'Seleccione el tipo de usuario.',
          'user_password.required' => 'La contraseña es obligatoria.',
          'user_password.min' => 'La contraseña debe tener al menos 8 caracteres.',
          'user_status.required' => 'Seleccione el estado del usuario.',
      ]);

      LoginDetail::create([
          'Employee_id' => strtoupper(Str::random(8)),
          'Username' => $request->username,
          'Email' => $request->user_email,
          'Password' => Hash::make($request->user_password),
          'Account_Type' => $request->user_type,
          'Status' => $request->user_status,
      ]);

      return response()->json([
          'success' => true,
          'message' => 'Usuario agregado correctamente.'
      ]);
  }


  // ACTUALIZAR USUARIO
  public function update(Request $request, $id)
  {
      $user = LoginDetail::findOrFail($id);

      $request->validate([
          'username' => [
              'required',
              'string',
              'max:255',
              Rule::unique('logindetail', 'Username')->ignore($user->ID, 'ID'),
          ],

          'user_email' => [
              'required',
              'email',
              'max:255',
              Rule::unique('logindetail', 'Email')->ignore($user->ID, 'ID'),
          ],

          'user_type' => 'required|in:Admin,Operator,Inquiry',

          'user_password' => 'nullable|string|min:8',

          'user_status' => 'required|in:Active,Banned',

      ], [
          'username.required' => 'El nombre de usuario es obligatorio.',
          'username.unique' => 'Este nombre de usuario ya está registrado.',

          'user_email.required' => 'El correo electrónico es obligatorio.',
          'user_email.email' => 'El correo electrónico no es válido.',
          'user_email.unique' => 'Este correo ya está registrado.',

          'user_type.required' => 'Seleccione el tipo de usuario.',

          'user_password.min' => 'La contraseña debe tener al menos 8 caracteres.',

          'user_status.required' => 'Seleccione el estado del usuario.',
      ]);

      $user->Username = $request->username;
      $user->Email = $request->user_email;
      $user->Account_Type = $request->user_type;
      $user->Status = $request->user_status;

      // Actualizar contraseña solamente si se ingresó una nueva
      if ($request->filled('user_password')) {
          $user->Password = Hash::make($request->user_password);
      }

      $user->save();

      return response()->json([
          'success' => true,
          'message' => 'Usuario actualizado correctamente.'
      ]);
  }


  // ELIMINAR USUARIO
  public function destroy($id)
  {
      $user = LoginDetail::find($id);

      if (!$user) {
          return response()->json([
              'success' => false,
              'message' => 'El usuario no existe.'
          ], 404);
      }

      $user->delete();

      return response()->json([
          'success' => true,
          'message' => 'Usuario eliminado correctamente.'
      ]);
  } 


}
