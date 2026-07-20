<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;

use App\Http\Requests\UpdateUserRequest;

use App\Models\User;

use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{

    public function index(Request $request)
{
    $buscar = $request->buscar;

    $users = User::when($buscar,function($query,$buscar){

        $query->where('name','LIKE',"%$buscar%")
              ->orWhere('email','LIKE',"%$buscar%");

    })

    ->latest()

    ->paginate(10);

    return view(
        'users.index',
        compact(
            'users',
            'buscar'
        )
    );
}
    public function create()
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request)
    {
        User::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'password'=>Hash::make($request->password),
        'role'=>$request->role
        ]);

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                'Usuario creado correctamente.'
            );

    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function edit(User $user)
{

    return view(

        'users.edit',

        compact('user')

    );

}
    public function update(UpdateUserRequest $request, User $user)
{

    $user->update([

        'name'=>$request->name,

        'email'=>$request->email,

        'role'=>$request->role

    ]);

    if($request->filled('password')){

        $user->password = Hash::make($request->password);

        $user->save();

    }

    return redirect()

        ->route('users.index')

        ->with(

            'success',

            'Usuario actualizado correctamente.'

        );

}

    public function destroy(User $user)
{

    $user->delete();

    return redirect()

        ->route('users.index')

        ->with(

            'success',

            'Usuario eliminado correctamente.'

        );

}
}
