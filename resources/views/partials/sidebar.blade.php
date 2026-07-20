<aside class="admin-sidebar" id="adminSidebar">

    <div class="sidebar-header">

        <a class="brand-mark" href="{{ route('dashboard') }}">

            <span class="brand-icon">

                <i class="bi bi-grid-1x2-fill"></i>

            </span>

            <span class="brand-copy">

                <span class="brand-title">
                    EXAMEN DESARROLLO
                </span>

                <span class="brand-subtitle">
                    Laravel 10 CRUD
                </span>

            </span>

        </a>
        <p class="text-uppercase small text-secondary ps-3 mt-3 mb-2">
          Menú Principal
        </p>

    </div>

    <nav class="sidebar-nav">

        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
           href="{{ route('dashboard') }}">

            <span class="nav-icon">

                <i class="bi bi-speedometer2"></i>

            </span>

            <span class="nav-text">

                Dashboard

            </span>

        </a>

        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
           href="{{ route('users.index') }}">

            <span class="nav-icon">

                <i class="bi bi-people"></i>

            </span>

            <span class="nav-text">

                Usuarios

            </span>

        </a>

        <a class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}"
           href="{{ route('roles.index') }}">

            <span class="nav-icon">

                <i class="bi bi-person-badge"></i>

            </span>

            <span class="nav-text">

                Roles

            </span>

        </a>

        <a class="nav-link {{ request()->routeIs('permisos.*') ? 'active' : '' }}"
           href="{{ route('permisos.index') }}">

            <span class="nav-icon">

                <i class="bi bi-shield-lock"></i>

            </span>

            <span class="nav-text">

                Permisos

            </span>

        </a>

    </nav>

    <div class="sidebar-user">

        <img class="avatar-img avatar-md sidebar-user-avatar"
             src="{{ asset('assets/images/avatar/avatar.jpg') }}">

        <strong>

            {{ Auth::user()->name }}

        </strong>

        <small>

            {{ Auth::user()->email }}

        </small>

    </div>

</aside>