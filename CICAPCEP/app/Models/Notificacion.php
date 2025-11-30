<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
   
protected $table = 'notificaciones';
    protected $fillable = [
        'titulo',
        'mensaje',
        'tipo_destinatario',
        'creado_por',
    ];

    public function creador()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function vistas()
    {
        return $this->hasMany(NotificacionVista::class, 'notificacion_id');
    }
}
