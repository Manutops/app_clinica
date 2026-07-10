<?php

// Este archivo define el controlador LoginController, que maneja la autenticación de usuarios.
// En Laravel, los controladores son clases que contienen métodos (funciones) para manejar las peticiones HTTP.
// Cada método corresponde a una ruta y procesa la lógica antes de devolver una respuesta (vista, redirección, etc.).

namespace App\Http\Controllers; // Agrupa el controlador en la carpeta Controllers

use Illuminate\Http\Request; // Importa la clase Request para manejar datos de formularios
use Illuminate\Support\Facades\Auth; // Facade para autenticación (login/logout)
use Illuminate\Support\Facades\Hash; // Facade para hashear contraseñas (aunque no se usa aquí)

class LoginController extends Controller // Hereda de Controller base de Laravel
{
    // Método para mostrar el formulario de login
    // Se llama cuando el usuario visita /login
    public function showLoginForm()
    {
        // Devuelve la vista 'auth.login', que es el formulario HTML
        return view('auth.login');
    }

    // Método para procesar el login
    // Se llama cuando se envía el formulario POST a /login
    public function login(Request $request)
    {
        // Valida los datos del formulario: email requerido y válido, password requerida
        $request->validate([
            'email' => 'required|email', // Campo obligatorio y debe ser email
            'password' => 'required', // Campo obligatorio
        ]);

        // Intenta autenticar al usuario con email y password
        // Auth::attempt() verifica en la BD y crea sesión si es correcto
        if (Auth::attempt($request->only('email', 'password'))) {
            // Si login exitoso, redirige al dashboard o a donde intentaba ir
            return redirect()->intended('/dashboard');
        }

        // Si falla, regresa al formulario con error
        return back()->withErrors(['email' => 'Credenciales incorrectas.']);
    }

    // Método para cerrar sesión
    // Se llama con POST a /logout
    public function logout()
    {
        // Cierra la sesión del usuario actual
        Auth::logout();
        // Redirige a la página principal
        return redirect('/');
    }
}
