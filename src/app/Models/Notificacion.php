<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    protected $table = 'notificaciones';
    public $timestamps = false;

    protected $fillable = [
        'usuario_id', 'cita_id', 'tipo', 'mensaje', 'fecha_envio', 'leido'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($notificacion) {
            $notificacion->fecha_envio = $notificacion->fecha_envio ?? now();
        });
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function cita()
    {
        return $this->belongsTo(Cita::class, 'cita_id');
    }
}
