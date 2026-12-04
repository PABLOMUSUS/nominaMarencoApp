<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use App\Models\LoginDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Login extends Controller
{
    public function showLogin()
    {
        return view('content.authentications.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Ingrese su usuario o correo electrónico.',
            'password.required' => 'Ingrese su contraseña.',
        ]);

        // Buscar por Username o Email
        $user = LoginDetail::where('Username', $request->username)
            ->orWhere('Email', $request->username)
            ->first();

        // Validar existencia del usuario
        if (!$user) {

            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'login' => 'Usuario o contraseña incorrectos.'
                ]);
        }

        // Validar estado de la cuenta
        if ($user->Status !== 'Active') {

            $message = $user->Status === 'Banned'
                ? 'Su cuenta ha sido desactivada. Contacte al administrador.'
                : 'Su cuenta no está activa. Contacte al administrador.';

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['login' => $message]);
        }

        // Validar roles permitidos
        $roles = [
            'Admin',
            'Operator',
            'Employee',
            'Inquiry'
        ];

        if (!in_array($user->Account_Type, $roles, true)) {

            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'login' => 'Su cuenta no tiene un rol autorizado.'
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Validar contraseña y migrar MD5 si todavía existe
        |--------------------------------------------------------------------------
        */

        $storedPassword = $user->Password;
        $password = $request->password;

        $isLegacyMD5 = preg_match('/^[a-f0-9]{32}$/i', $storedPassword);

        if ($isLegacyMD5) {

            $passwordValid = hash_equals(
                strtolower($storedPassword),
                md5($password)
            );

            // Actualizar automáticamente a Bcrypt
            if ($passwordValid) {

                $user->Password = Hash::make($password);

                $user->save();
            }

        } else {

            $passwordValid = Hash::check(
                $password,
                $storedPassword
            );

        }

        if (!$passwordValid) {

            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'login' => 'Usuario o contraseña incorrectos.'
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Iniciar sesión Laravel
        |--------------------------------------------------------------------------
        */

        Auth::login($user);

        $request->session()->regenerate();

        /*
        |--------------------------------------------------------------------------
        | Redireccionar según el rol
        |--------------------------------------------------------------------------
        */

        switch ($user->Account_Type) {

            case 'Admin':

                return redirect()->route('seleccionarEmpresa');

            case 'Operator':

                return redirect()->route('operator.dashboard');

            case 'Employee':

                return redirect()->route('employee.dashboard');

            case 'Inquiry':

                return redirect()->route('inquiry.dashboard');

            default:

                Auth::logout();

                return redirect()->route('login');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}