<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize()
{
    return true;
}

public function rules()
{
    return [

        'name' => 'required|max:255',

        'email' => 'required|email|unique:users,email',

        'password' => 'required|min:8',

        'role' => 'required'

    ];
}

public function messages()
{
    return [

        'name.required' => 'El nombre es obligatorio.',

        'email.required' => 'El correo es obligatorio.',

        'email.unique' => 'Ese correo ya existe.',

        'password.required' => 'La contraseña es obligatoria.',

        'role.required' => 'Debe seleccionar un rol.'

    ];
}
}
