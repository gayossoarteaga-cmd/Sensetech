<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'matricula',
        'email',
        'password',
        'rol'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    /*public function evaluaciones()
    {
        return $this->belongsToMany(Evaluacion::class, 'evaluacion_estudiante', 'id_estudiante', 'id_evaluacion')
                    ->withPivot('fecha_realizada')
                    ->withTimestamps();
    }*/
   /* public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class, 'id_estudiante');
    }
    //En el modelo User, deberías declarar una relación de muchos a muchos con Evaluacion a través de la tabla intermedia evaluacion_estudiante.
    /*public function evaluaciones()
    {
        return $this->hasMany(EvaluacionEstudiante::class, 'id_estudiante');
    }*/
    /*public function evaluaciones()
    {
        return $this->belongsToMany(Evaluacion::class, 'evaluacion_estudiante', 'id_estudiante', 'id_evaluacion')
                    ->withPivot('fecha_realizada', 'id_evaluacion_estudiante'); // Si deseas acceder al campo adicional en la tabla intermedia
    }
    /**para ver los cursos y evaluaciones del  usaario */

    public function estudiante()
    {
        return $this->hasOne(Estudiante::class, 'id_usuario');
    }

    // Relación uno a uno con Profesor
    public function profesor()
    {
        return $this->hasOne(Profesor::class, 'id_usuario');
    }
    // Relación polimórfica uno a uno con foto
    public function foto()
{
    return $this->morphOne(Foto::class, 'fotoable');
}

public function cursos()
{
    return $this->belongsToMany(Curso::class, 'solicitudes_cursos', 'estudiante_id', 'curso_id');
}
public function hasRole($role)
{
    return $this->role === $role;
}
public function solicitudes()
{
    return $this->hasMany(SolicitudCurso::class, 'estudiante_id');
}



}
