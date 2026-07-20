<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Campos asignables.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Campos ocultos.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Conversión de atributos.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relación Usuario -> Roles
     */
    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'user_has_roles',
            'id_user',
            'id_role'
        );
    }

    /**
     * Obtener el primer rol del usuario.
     */
    public function getRoleNameAttribute()
    {
        return optional($this->roles->first())->nombre;
    }
}