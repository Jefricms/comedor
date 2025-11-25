<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donacion extends Model
{
    // Es buena práctica incluir HasFactory
    use HasFactory;

    // Define el nombre de la tabla
    protected $table = 'donaciones';

    // Lista de campos que se pueden asignar desde el formulario (PROTECCIÓN DE ASIGNACIÓN MASIVA)
    protected $fillable = [
        'nombre_donante',
        'monto',
        'tipo_donacion',
        'fecha',
        'observaciones',
    ];

    // Asegura que el campo 'fecha' sea tratado como un objeto de fecha/tiempo (Carbon)
    protected $casts = [
        'fecha' => 'date',
    ];
}