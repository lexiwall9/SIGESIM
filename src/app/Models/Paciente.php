<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $table = 'pacientes';
    public $timestamps = false;

    protected $fillable = [
        'usuario_id', 'fecha_nacimiento', 'genero',
        'direccion', 'telefono', 'seguro_medico'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function citas()
    {
        return $this->hasMany(Cita::class, 'paciente_id');
    }

    public function seguimientos()
    {
        return $this->hasMany(Seguimiento::class, 'paciente_id');
    }
}
