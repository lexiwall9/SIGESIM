<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Medico;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index()
    {
        $citasPorEspecialidad = Cita::select('especialidad', DB::raw('count(*) as total'))
            ->groupBy('especialidad')
            ->get();

        $citasPorMedico = Cita::with('medico.usuario')
            ->select('medico_id', DB::raw('count(*) as total'))
            ->groupBy('medico_id')
            ->get();

        $citasPorUrgencia = Cita::select('nivel_urgencia', DB::raw('count(*) as total'))
            ->groupBy('nivel_urgencia')
            ->get();

        return view('admin.reportes.index', compact('citasPorEspecialidad', 'citasPorMedico', 'citasPorUrgencia'));
    }
}
