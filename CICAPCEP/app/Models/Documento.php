<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    use HasFactory;
    protected $table = 'documento'; // Especifica que la tabla se llama 'curso' y no 'cursos'
    protected $primaryKey = 'id_documento'; // Especificar la clave primaria
    // Campos que pueden ser asignados masivamente
    protected $fillable = [
        'origen',
        'tipo_documento',
        'estado',
        'id_archivo'
    ];

    // Relación polimórfica: un documento puede pertenecer a una inscripción o evaluación, etc.
    public function documentable()
    {
        return $this->morphTo();
    }

    // Relación con Archivo
    public function archivo()
    {
        return $this->belongsTo(Archivo::class, 'id_archivo');
    }
    /*
    public function curso()
    {
        //belongsTo = uno a muchos
        return $this->belongsTo(Curso::class, 'id_curso');
    }

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class, 'id_edicion_curso');
    }
    public function evaluacion()
    {
        //belongsTo = uno a muchos
        return $this->belongsTo(Evaluacion::class, 'id_evaluacion');
    }
    public function evaluacion_alumno()
    {
        //belongsTo = uno a muchos
        return $this->belongsTo(evaluacion::class, 'id_evaluacion_estudiante');
    }
    public function documentable()
    {
        return $this->morphTo();
    }

    // Relación con archivo
    public function archivo()
    {
        return $this->belongsTo(Archivo::class, 'id_archivo', 'id_archivo');
    }*/
}

