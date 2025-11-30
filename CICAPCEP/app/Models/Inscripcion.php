<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    use HasFactory;

    protected $table = 'inscripcion';
    protected $primaryKey = 'id_inscripcion';

    protected $fillable = [
        'id_estudiante',
        'id_profesor',
        'id_edicion_curso',
    ];

    // Relación con la tabla edicion_curso
    public function edicionCurso()
    {
        return $this->belongsTo(EdicionCurso::class, 'id_edicion_curso');
    }

    // A través de la edición se puede acceder al curso
    public function curso()
    {
        return $this->hasOneThrough(
            Curso::class,
            EdicionCurso::class,
            'id_edicion_curso', // Foreign key en EdicionCurso
            'id_curso',         // Foreign key en Curso
            'id_edicion_curso', // Local key en Inscripcion
            'id_curso'          // Local key en EdicionCurso
        );
    }

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante');
    }

    public function profesor()
    {
        return $this->belongsTo(Profesor::class, 'id_profesor');
    }

    public function documentos()
    {
        return $this->morphMany(Documento::class, 'documentable');
    }
}
