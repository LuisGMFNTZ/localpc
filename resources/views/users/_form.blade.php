<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">

            Nombre

        </label>

        <input
            type="text"
            name="name"
            class="form-control"
            value="{{ old('name', $user->name ?? '') }}"
            required>

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">

            Correo

        </label>

        <input
            type="email"
            name="email"
            class="form-control"
            value="{{ old('email', $user->email ?? '') }}"
            required>

    </div>

</div>

<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">

            Contraseña

        </label>

        <input
            type="password"
            name="password"
            class="form-control">

        @isset($user)

            <small class="text-muted">

                Déjelo vacío para conservar la contraseña.

            </small>

        @endisset

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">

            Rol

        </label>

        <select
            class="form-select"
            name="role">

            <option value="Administrador"

                @selected(old('role',$user->role ?? '')=="Administrador")>

                Administrador

            </option>

            <option value="Editor"

                @selected(old('role',$user->role ?? '')=="Editor")>

                Editor

            </option>

            <option value="Usuario"

                @selected(old('role',$user->role ?? '')=="Usuario")>

                Usuario

            </option>

        </select>

    </div>

</div>

<div class="mt-4">

    <button class="btn btn-primary">

        <i class="bi bi-check-circle"></i>

        Guardar

    </button>

    <a
        href="{{ route('users.index') }}"
        class="btn btn-secondary">

        Cancelar

    </a>

</div>