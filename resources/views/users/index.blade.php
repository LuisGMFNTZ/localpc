@extends('layouts.app')

@section('title','Usuarios')

@section('page-title','Gestión de Usuarios')

@section('content')

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between">

        <h5>

            Usuarios

        </h5>

        <a
            href="{{ route('users.create') }}"
            class="btn btn-success">

            <i class="bi bi-person-plus-fill"></i>

            Nuevo Usuario

        </a>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Nombre</th>

                    <th>Correo</th>

                    <th>Rol</th>

                    <th width="180">

                        Acciones

                    </th>

                </tr>

            </thead>

            <tbody>

            @forelse($users as $user)

                <tr>

                    <td>{{ $user->id }}</td>

                    <td>{{ $user->name }}</td>

                    <td>{{ $user->email }}</td>

                    <td>

                        <span class="badge bg-primary">

                            {{ $user->role }}

                        </span>

                    </td>

                    <td>

                        <a
                            href="{{ route('users.edit',$user) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form
                            action="{{ route('users.destroy',$user) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                onclick="return confirm('¿Eliminar usuario?')"
                                class="btn btn-danger btn-sm">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="5"
                        class="text-center">

                        No existen usuarios registrados.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="card-footer">

        {{ $users->links() }}

    </div>

</div>

@endsection