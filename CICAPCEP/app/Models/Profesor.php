<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profesor extends Model
{
    use HasFactory;
    protected $table = 'profesor'; // Especifica que la tabla se llama 'curso' y no 'cursos'
    protected $primaryKey = 'id_profesor'; // Especificar la clave primaria
    // sobreescribir los nombres de las columnas 

    protected $fillable = [
        'id_usuario'
    ];
    // Relación inversa: este estudiante pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }
}
