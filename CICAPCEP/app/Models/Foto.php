<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    protected $table = 'foto'; // Especifica que la tabla se llama 'curso' y no 'cursos'
    protected $primaryKey = 'id_foto'; // Especificar la clave primaria
    // sobreescribir los nombres de las columnas 

     // Campos que pueden ser asignados masivamente
     protected $fillable = [
        'id_archivo',
        'fotoable_id',
        'fotoable_type'
    ];

    // Relación polimórfica: una foto puede pertenecer a un curso, usuario, evaluación, etc.
    public function fotoable()
    {
        return $this->morphTo();
    }
    
    // Relación con Archivo
    public function archivo()
{
    return $this->belongsTo(Archivo::class, 'id_archivo');
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
