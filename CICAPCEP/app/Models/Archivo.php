<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archivo extends Model
{
    use HasFactory;
   
    
    // Definir la tabla si es diferente al nombre por defecto
    protected $table = 'archivo';
    protected $primaryKey = 'id_archivo'; // Especificar la clave primaria
    // Campos que pueden ser asignados masivamente
    protected $fillable = [
        'nombre_archivo',
        'url',
        'tipo_archivo',
        'extension'
    ];
    // Relación polimórfica: un archivo puede pertenecer a muchos modelos
    public function fotoable()
    {
        return $this->morphTo();
    }
    // Archivo.php
    public function documentos()
    {
        return $this->hasMany(Documento::class, 'id_archivo');
    }
    

}
