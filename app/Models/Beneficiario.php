<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficiario extends Model
{
    use HasFactory;

    // Define el nombre de la tabla si no sigue la convención de pluralización de Laravel.
    // En este caso, el nombre de la tabla es 'beneficiarios', lo cual es estándar.
    protected $table = 'beneficiarios'; 

    // Define los campos que se pueden asignar masivamente (protección contra asignación masiva).
    protected $fillable = [
        'nombre_completo',
        'dni',
        'edad',
        'direccion',
        'tipo_apoyo',
        'es_gratuito',
        'observaciones',
    ];

    // Define los tipos de datos para asegurar que 'es_gratuito' siempre sea booleano.
    protected $casts = [
        'es_gratuito' => 'boolean',
    ];
}