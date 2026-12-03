<?php

namespace App\Http\Controllers\Captura;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Muestra el formulario de inicio de sesión
    public function showLogin()
    {
        return view('captura.login');
    }

    // Revisa el correo y la contraseña
    public function login(Request $request)
    {
        $datos = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Escribe tu correo.',
            'email.email' => 'El correo no es válido.',
            'password.required' => 'Escribe tu contraseña.',
        ]);

        if (Auth::attempt($datos, $request->boolean('recordar'))) {
            $request->session()->regenerate(); // nueva sesión por seguridad

             return redirect()->intended(route('dashboard'))
            ->with('marcar_pestana', true); 
        }

        return back()
            ->withErrors(['email' => 'El correo o la contraseña son incorrectos.'])
            ->onlyInput('email');
    }

    // Muestra el formulario de registro
    public function showRegistro()
    {
        return view('captura.registro');
    }

    // Valida y guarda el nuevo usuario
    public function registro(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[\pL\s]+$/u'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'regex:/[A-Za-z]/', 'regex:/[0-9]/', 'confirmed'],
        ], [
            'name.required' => 'Escribe tu nombre.',
            'name.min' => 'El nombre debe tener al menos 3 letras.',
            'name.max' => 'El nombre es demasiado largo.',
            'name.regex' => 'El nombre solo puede tener letras y espacios.',
            'email.required' => 'Escribe tu correo.',
            'email.email' => 'El correo no es válido.',
            'email.max' => 'El correo es demasiado largo.',
            'email.unique' => 'Ya existe una cuenta con este correo.',
            'password.required' => 'Escribe una contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.regex' => 'La contraseña debe tener letras y números.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        // Guarda el usuario con la contraseña cifrada (rol de consulta)
        $usuario = User::create([
            'name' => trim($datos['name']),
            'email' => strtolower($datos['email']),
            'password' => Hash::make($datos['password']),
            'role' => 'usuario',
        ]);
     

        // Entra directo después de registrarse
        Auth::login($usuario);
        $request->session()->regenerate();

            return redirect()->route('dashboard')
            ->with('success', '¡Cuenta creada! Bienvenido al sistema.')
            ->with('marcar_pestana', true); // autoriza esta pestaña
    }

    // Cierra la sesión
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Cerraste sesión correctamente.');
    }
}