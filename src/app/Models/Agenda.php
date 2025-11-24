<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $table = 'agendas';
    public $timestamps = false;

    protected $fillable = [
        'medico_id', 'fecha', 'hora_inicio', 'hora_fin', 'disponible'
    ];

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'medico_id');
    }
}
