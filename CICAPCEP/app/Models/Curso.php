<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    use HasFactory;

    // Laravel por convención buscaría la tabla 'cursos', así que ya no necesitas esta línea:
    // protected $table = 'curso'; ← Esta la quitamos porque ahora tu tabla se llamará 'cursos'

    protected $table = 'cursos'; // Especificamos la tabla correcta en plural
    protected $primaryKey = 'id_curso'; // Llave primaria personalizada

    protected $fillable = [
        'nombre_curso',
        'descripcion',
    ];

    public function ediciones()
    {
        // Relación uno a muchos: un curso puede tener muchas ediciones
        return $this->hasMany(EdicionCurso::class, 'id_curso');
    }

    public function archivo()
    {
        // Relación polimórfica uno a uno
        return $this->morphOne(Archivo::class, 'archivable');
    }

    public function foto()
    {
        // Relación polimórfica uno a uno
        return $this->morphOne(Foto::class, 'fotoable');
    }
     public function estudiantes()
{
    return $this->belongsToMany(
        User::class,
        'solicitudes_cursos',  // aquí va el nombre exacto de la tabla pivote
        'curso_id',
        'estudiante_id'
    );
}
public function solicitudes()
{
    return $this->hasMany(SolicitudCurso::class, 'curso_id');
}


}
