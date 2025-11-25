<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beneficiario;
use App\Models\Donacion;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    // PÁGINA PRINCIPAL DE REPORTES
    public function index()
    {
        $beneficiarios = Beneficiario::all();
        $donaciones = Donacion::all();

        return view('reportes', compact('beneficiarios', 'donaciones'));
    }

    // EXPORTAR SOLO MYSQL A PDF
    public function exportarPDF()
    {
        $beneficiarios = Beneficiario::all();
        $donaciones = Donacion::all();

        $pdf = Pdf::loadView('reportes_pdf', compact('beneficiarios', 'donaciones'))
                    ->setPaper('a4', 'portrait');

        return $pdf->download('reporte_comedor_publico.pdf');
    }
}