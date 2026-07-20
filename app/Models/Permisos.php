<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Permission extends Model
{
    use HasFactory;

    protected $table = 'permisos';

    protected $fillable = [

        'nombre'

    ];

    public function roles()
    {
        return $this->belongsToMany(

            Role::class,

            'roles_has_permission',

            'id_permisos',

            'id_role'

        );
    }
}