<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    protected $table = 'medicos';
    public $timestamps = false;

    protected $fillable = [
        'usuario_id', 'especialidad', 'numero_colegiatura',
        'telefono', 'horario_atencion'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function citas()
    {
        return $this->hasMany(Cita::class, 'medico_id');
    }

    public function agendas()
    {
        return $this->hasMany(Agenda::class, 'medico_id');
    }
}
