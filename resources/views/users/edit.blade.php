@extends('layouts.app')

@section('title','Editar Usuario')

@section('page-title','Editar Usuario')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">

        <h5>

            Editar Usuario

        </h5>

    </div>

    <div class="card-body">

        <form
            action="{{ route('users.update',$user) }}"
            method="POST">

            @csrf

            @method('PUT')

            @include('users._form')

        </form>

    </div>

</div>

@endsection