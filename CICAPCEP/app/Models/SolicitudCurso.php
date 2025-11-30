<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitudCurso extends Model
{
    protected $table = 'solicitud_cursos';

    protected $fillable = [
        'curso_id',
        'estudiante_id',
        'estado',
    ];

    // Relación con el modelo Curso
    public function curso()
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }

    // Relación con el modelo User (estudiante)
    public function estudiante()
    {
        return $this->belongsTo(User::class, 'estudiante_id');
    }
    public function solicitudes()
{
    return $this->hasMany(SolicitudCurso::class, 'estudiante_id', 'id_usuario');
}





}
