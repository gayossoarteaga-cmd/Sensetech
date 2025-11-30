<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    use HasFactory;
    protected $table = 'estudiante'; // Especifica que la tabla se llama 'curso' y no 'cursos'
    protected $primaryKey = 'id_estudiante'; // Especificar la clave primaria
    // sobreescribir los nombres de las columnas 

    protected $fillable = [
        'id_usuario'
    ];
   // Relación inversa: este estudiante pertenece a un usuario
   public function user()
   {
       return $this->belongsTo(User::class, 'id_usuario');
   }
   public function inscripciones()
   {
       return $this->hasMany(Inscripcion::class, 'id_estudiante');
   }
    public function evaluaciones()
    {
        return $this->belongsToMany(Evaluacion::class, 'evaluacion_estudiante', 'id_estudiante', 'id_evaluacion')
                    ->withPivot('fecha_realizada', 'id_evaluacion_estudiante'); 
    }
    public function foto()
    {
        return $this->morphOne(Foto::class, 'fotoable');
    }
    public function evaluacionesEstudiante()
    {
        return $this->hasMany(EvaluacionEstudiante::class, 'id_estudiante');
    }
    public function solicitudes()
{
    return $this->hasMany(Solicitud::class, 'id_estudiante');
}


}
