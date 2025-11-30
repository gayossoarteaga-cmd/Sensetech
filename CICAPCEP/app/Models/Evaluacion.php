<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluacion extends Model
{
    use HasFactory;
    protected $table = 'evaluacion'; // Especifica que la tabla se llama 'curso' y no 'cursos'
    protected $primaryKey = 'id_evaluacion'; // Especificar la clave primaria
    protected $fillable = [
        'nombre_evaluacion',
        'descripcion'
    ];

    //En el modelo Evaluacion, deberías declarar la relación de muchos a muchos con User a través de la misma tabla intermedia.
    
    public function estudiantes()
    {
        return $this->belongsToMany(User::class, 'evaluacion_estudiante', 'id_evaluacion', 'id_estudiante')
                    ->withPivot('fecha_realizada', 'id_evaluacion_estudiante'); // Si deseas acceder a la fecha realzada u otros campos en la tabla intermedia
    }
    public function archivo()
    {
        return $this->morphOne(Archivo::class, 'archivable');
    }
    // Inscripcion.php
    public function documentos()
    {
        return $this->morphMany(Documento::class, 'documentable');
    }
    public function foto()
    {
        return $this->morphOne(Foto::class, 'fotoable');
    }
}
