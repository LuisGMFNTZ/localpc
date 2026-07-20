<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsuarios = User::count();

        $totalRoles = Role::count();

        $totalPermisos = Permission::count();

        $ultimosUsuarios = User::latest()
                                ->take(5)
                                ->get();

        return view('dashboard', compact(

            'totalUsuarios',
            'totalRoles',
            'totalPermisos',
            'ultimosUsuarios'

        ));
    }
}