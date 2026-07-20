@extends('layouts.app')

@section('title','Detalle del Usuario')

@section('page-title','Detalle del Usuario')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <h5>Información del Usuario</h5>
    </div>

    <div class="card-body">
        <p><strong>Nombre:</strong> {{ $user->name }}</p>
        <p><strong>Correo:</strong> {{ $user->email }}</p>
        <p><strong>Rol:</strong> {{ $user->role }}</p>
    </div>

    <div class="card-footer">
        <a href="{{ route('users.index') }}" class="btn btn-secondary">
            Volver
        </a>
    </div>
</div>

@endsection