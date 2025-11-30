<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EdicionCurso extends Model
{
    use HasFactory;
    protected $table = 'edicion_curso'; // Especifica que la tabla se llama 'curso' y no 'cursos'
    protected $primaryKey = 'id_edicion_curso'; // Especificar la clave primaria
    protected $fillable = [
        'numero_edicion',
        'id_curso',
        'fecha_inicio',
        'fecha_fin'
    ];
    public function curso()
    {
        //belongsTo = uno a muchos
        return $this->belongsTo(Curso::class, 'id_curso');
    }

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class, 'id_edicion_curso');
    }

}
