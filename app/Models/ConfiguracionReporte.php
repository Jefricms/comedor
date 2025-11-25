<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfiguracionReporte extends Model
{
    // Nombre de la tabla en la BD
    protected $table = 'configuraciones_reportes';

    // Campos que se pueden llenar (fillable)
    protected $fillable = [
        'titulo',
        'descripcion',
        'tipo_reporte',
        'fecha_inicio',
        'fecha_fin'
    ];

    // Opcional: desactivar timestamps si no los usarás
    // public $timestamps = false;
}