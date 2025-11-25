<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donacion;           // Modelo de Donaciones
use Illuminate\Validation\Rule;    // Para validación en el update

class DonacionController extends Controller
{
    /**
     * Muestra la lista de donaciones.
     */
    public function index()
    {
        // Trae todas las donaciones de la BD
        $donaciones = Donacion::orderBy('created_at', 'desc')->get();

        // Retorna la vista resources/views/donaciones.blade.php
        return view('donaciones', compact('donaciones'));
    }

    /**
     * Guarda una nueva donación en la base de datos.
     */
    public function store(Request $request)
    {
        // Validar datos del formulario
        $validatedData = $request->validate([
            // 👇 Ajusta estos nombres a los que tengas en tu formulario / migración
            'nombre_donante'  => 'required|string|max:150',
            'monto'           => 'required|numeric|min:0',
            'tipo_donacion'   => 'required|string|max:100',
            'fecha'           => 'required|date',
            'observaciones'   => 'nullable|string',
        ]);

        // Crear registro
        Donacion::create($validatedData);

        // Redirigir con mensaje
        return redirect()
            ->route('donaciones.index')
            ->with('success', 'Donación registrada correctamente.');
    }

    /**
     * Muestra el formulario de edición de una donación.
     */
    public function edit($id)
    {
        $donacion = Donacion::findOrFail($id);

        // Vista: resources/views/donaciones-edit.blade.php
        return view('donaciones-edit', compact('donacion'));
    }

    /**
     * Actualiza una donación existente.
     */
    public function update(Request $request, $id)
    {
        $donacion = Donacion::findOrFail($id);

        // Validar datos
        $validatedData = $request->validate([
            // Igual que en store, ajusta a tus campos reales
            'nombre_donante'  => 'required|string|max:150',
            'monto'           => 'required|numeric|min:0',
            'tipo_donacion'   => 'required|string|max:100',
            'fecha'           => 'required|date',
            'observaciones'   => 'nullable|string',
        ]);

        // Actualizar registro
        $donacion->update($validatedData);

        return redirect()
            ->route('donaciones.index')
            ->with('success', 'Donación actualizada correctamente.');
    }

    /**
     * Elimina una donación.
     */
    public function destroy($id)
    {
        $donacion = Donacion::findOrFail($id);
        $donacion->delete();

        return redirect()
            ->route('donaciones.index')
            ->with('success', 'Donación eliminada correctamente.');
    }
}