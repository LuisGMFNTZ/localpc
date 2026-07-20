@extends('layouts.app')

@section('title','Nuevo Usuario')

@section('page-title','Nuevo Usuario')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">

        <h5>

            Registrar Usuario

        </h5>

    </div>

    <div class="card-body">

        <form
            action="{{ route('users.store') }}"
            method="POST">

            @csrf

            @include('users._form')

        </form>

    </div>

</div>

@endsection