<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda;

class AgendaController extends Controller
{
    public function index()
    {
        $medicoId = session('usuario.medico_id');
        $agendas = Agenda::where('medico_id', $medicoId)
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->get();

        return view('medico.agenda.index', compact('agendas'));
    }

    public function create()
    {
        return view('medico.agenda.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'hora_inicio' => 'required',
            'hora_fin' => 'required|after:hora_inicio',
            'disponible' => 'required|boolean'
        ]);

        Agenda::create([
            'medico_id' => session('usuario.medico_id'),
            'fecha' => $request->fecha,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $request->hora_fin,
            'disponible' => $request->disponible,
        ]);

        return redirect()->route('agenda.index')->with('success', 'Bloque de agenda registrado.');
    }

    public function edit($id)
    {
        $agenda = Agenda::findOrFail($id);
        return view('medico.agenda.edit', compact('agenda'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha' => 'required|date',
            'hora_inicio' => 'required',
            'hora_fin' => 'required|after:hora_inicio',
            'disponible' => 'required|boolean'
        ]);

        $agenda = Agenda::findOrFail($id);
        $agenda->update($request->all());

        return redirect()->route('agenda.index')->with('success', 'Agenda actualizada correctamente.');
    }

    public function destroy($id)
    {
        Agenda::destroy($id);
        return redirect()->route('agenda.index')->with('success', 'Agenda eliminada.');
    }
}
