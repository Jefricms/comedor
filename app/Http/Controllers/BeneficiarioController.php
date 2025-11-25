<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beneficiario;

class BeneficiarioController extends Controller
{
    /**
     * Muestra la página de beneficiarios (lista + formulario).
     */
    public function index()
    {
        // Trae todos los beneficiarios
        $beneficiarios = Beneficiario::all();

        // Carga la vista resources/views/beneficiarios.blade.php
        return view('beneficiarios', compact('beneficiarios'));
    }

    /**
     * Guarda un nuevo beneficiario.
     */
    public function store(Request $request)
    {
        // Validar datos del formulario de creación
        $validatedData = $request->validate([
            'nombre_completo' => 'required|string|max:150',
            'dni'            => 'required|string|max:10|unique:beneficiarios,dni',
            'edad'           => 'nullable|integer|min:1',
            'direccion'      => 'nullable|string|max:255',
            'tipo_apoyo'     => 'nullable|string|max:50',
            'observaciones'  => 'nullable|string',
        ]);

        // Por defecto será gratuito (si luego tienes checkbox, lo cambias)
        $validatedData['es_gratuito'] = true;

        // Crear registro
        Beneficiario::create($validatedData);

        return redirect()
            ->route('beneficiarios.index')
            ->with('success', 'Beneficiario agregado correctamente.');
    }

    /**
     * Muestra el formulario para editar un beneficiario.
     */
    public function edit($id)
    {
        $beneficiario = Beneficiario::findOrFail($id);

        // Vista: resources/views/beneficiarios-edit.blade.php
        return view('beneficiarios-edit', compact('beneficiario'));
    }

    /**
     * Actualiza un beneficiario.
     */
    public function update(Request $request, $id)
    {
        $beneficiario = Beneficiario::findOrFail($id);

        // Validar datos del formulario de edición
        $validatedData = $request->validate([
            'nombre_completo' => 'required|string|max:150',
            // unique ignorando el propio ID para que no dé error si no cambia el DNI
            'dni'            => 'required|string|max:10|unique:beneficiarios,dni,' . $beneficiario->id,
            'edad'           => 'nullable|integer|min:1',
            'direccion'      => 'nullable|string|max:255',
            'tipo_apoyo'     => 'nullable|string|max:50',
            'observaciones'  => 'nullable|string',
        ]);

        // Mantener o ajustar es_gratuito (por ahora lo dejamos true siempre)
        $validatedData['es_gratuito'] = $beneficiario->es_gratuito ?? true;

        // Actualizar registro
        $beneficiario->update($validatedData);

        return redirect()
            ->route('beneficiarios.index')
            ->with('success', 'Beneficiario actualizado correctamente.');
    }

    /**
     * Elimina un beneficiario.
     */
    public function destroy($id)
    {
        $beneficiario = Beneficiario::findOrFail($id);
        $beneficiario->delete();

        return redirect()
            ->route('beneficiarios.index')
            ->with('success', 'Beneficiario eliminado correctamente.');
    }
}