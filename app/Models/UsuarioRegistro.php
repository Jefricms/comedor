<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsuarioRegistro extends Model
{
    use HasFactory;

    protected $table = 'usuarios_registro';
    
    // Campos que se pueden asignar desde el formulario
    protected $fillable = [
        'nombre_completo',
        'email',
        'password',
        'codigo_autorizacion',
    ];

    // Oculta la contraseña al serializar el modelo
    protected $hidden = [
        'password',
    ];
}