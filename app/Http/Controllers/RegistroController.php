<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsuarioRegistro; // Usamos el Modelo que creamos
use Illuminate\Support\Facades\Hash; // Para encriptar la contraseña

class RegistroController extends Controller
{
    /**
     * Muestra la vista del formulario de registro.
     */
    public function create()
    {
        return view('registro');
    }

    /**
     * Procesa y guarda los datos del nuevo usuario.
     */
    public function store(Request $request)
    {
        // 1. Validar los datos del formulario (los nombres de los campos coinciden con la vista Blade)
        $validatedData = $request->validate([
            'nombre_completo' => 'required|string|max:150',
            // El email debe ser único en la tabla 'usuarios_registro'
            'email' => 'required|email|unique:usuarios_registro,email', 
            'password' => 'required|string|min:6', // Mínimo 6 caracteres para la contraseña
            // El código de autorización debe ser único y obligatorio
            'codigo_autorizacion' => 'required|string|max:50|unique:usuarios_registro,codigo_autorizacion', 
        ]);

        // 2. Crear el nuevo registro en la base de datos
        UsuarioRegistro::create([
            'nombre_completo' => $validatedData['nombre_completo'],
            'email' => $validatedData['email'],
            // ¡IMPORTANTE! Encriptar la contraseña antes de guardar
            'password' => Hash::make($validatedData['password']), 
            'codigo_autorizacion' => $validatedData['codigo_autorizacion'],
        ]);

        // 3. Redirigir al usuario al login con un mensaje de éxito
        return redirect('/login')->with('success', 'Registro exitoso. Ya puedes iniciar sesión.');
    }
}