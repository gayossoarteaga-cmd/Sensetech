<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluacionEstudiante extends Model
{
    use HasFactory;
    protected $table = 'evaluacion_estudiante'; // Especifica que la tabla se llama 'curso' y no 'cursos'
    protected $primaryKey = 'id_evaluacion_estudiante'; // Especificar la clave primaria
    protected $fillable = [
        'id_estudiante',
        'id_evaluacion',
        'fecha_realizada'
    ];
    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class, 'id_evaluacion');
    }
    public function documentos()
    {
        return $this->morphMany(Documento::class, 'documentable');
    }
}
