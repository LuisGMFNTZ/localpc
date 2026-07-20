<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = [

        'nombre'

    ];

    public function users()
    {
        return $this->belongsToMany(

            User::class,

            'user_has_roles',

            'id_role',

            'id_user'

        );
    }

    public function permissions()
    {
        return $this->belongsToMany(

            Permission::class,

            'roles_has_permission',

            'id_role',

            'id_permisos'

        );
    }
}