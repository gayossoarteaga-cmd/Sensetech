<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificacionVista extends Model
{
    protected $table = 'notificaciones_vistas'; // Asegúrate que el nombre coincida con tu migración real

    protected $fillable = [
        'notificacion_id',
        'usuario_id',
        'leido',
        'fecha_lectura',
    ];

    public $timestamps = true;

    public function notificacion()
    {
        return $this->belongsTo(Notificacion::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }


}
