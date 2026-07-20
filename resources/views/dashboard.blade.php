@extends('layouts.app')

@section('title','Dashboard')

@section('page-title','Dashboard')

@section('content')

<div class="row g-4">

    <div class="col-md-3">

        <div class="card border-0 shadow-sm">

            <div class="card-body text-center">

                <i class="bi bi-people-fill display-5 text-primary"></i>

                <h2 class="mt-3">

                    {{ $usuarios }}

                </h2>

                <p class="mb-0">

                    Usuarios

                </p>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card border-0 shadow-sm">

            <div class="card-body text-center">

                <i class="bi bi-person-badge-fill display-5 text-success"></i>

                <h2 class="mt-3">

                    {{ $roles }}

                </h2>

                <p class="mb-0">

                    Roles

                </p>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card border-0 shadow-sm">

            <div class="card-body text-center">

                <i class="bi bi-shield-lock-fill display-5 text-warning"></i>

                <h2 class="mt-3">

                    {{ $permisos }}

                </h2>

                <p class="mb-0">

                    Permisos

                </p>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card border-0 shadow-sm">

            <div class="card-body text-center">

                <i class="bi bi-person-circle display-5 text-danger"></i>

                <h5 class="mt-3">

                    {{ Auth::user()->name }}

                </h5>

                <p class="mb-0">

                    Bienvenido

                </p>

            </div>

        </div>

    </div>

</div>

<div class="row mt-4">

    <div class="col-md-12">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">

                <h5 class="mb-0">

                    Accesos rápidos

                </h5>

            </div>

            <div class="card-body">

                <a href="{{ route('users.index') }}"
                    class="btn btn-primary">

                    <i class="bi bi-people"></i>

                    Usuarios

                </a>

                <a href="{{ route('roles.index') }}"
                    class="btn btn-success">

                    <i class="bi bi-person-badge"></i>

                    Roles

                </a>

                <a href="{{ route('permisos.index') }}"
                    class="btn btn-warning">

                    <i class="bi bi-shield-lock"></i>

                    Permisos

                </a>

            </div>

        </div>

    </div>

</div>

<div class="row mt-4">

    <div class="col-md-12">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white">

                <h5 class="mb-0">

                    Últimos Usuarios Registrados

                </h5>

            </div>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>

                        <tr>

                            <th>Nombre</th>

                            <th>Email</th>

                            <th>Rol</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($ultimosUsuarios as $user)

                        <tr>

                            <td>{{ $user->name }}</td>

                            <td>{{ $user->email }}</td>

                            <td>{{ $user->role }}</td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="3">

                                No existen usuarios.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection