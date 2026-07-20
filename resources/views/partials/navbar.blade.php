<nav class="navbar admin-navbar navbar-expand bg-white shadow-sm">

    <div class="container-fluid px-3 px-lg-4">

        {{-- Botón Sidebar --}}
        <button
            class="sidebar-toggle"
            type="button"
            data-sidebar-toggle
            aria-controls="adminSidebar">

            <span></span>
            <span></span>
            <span></span>

        </button>

        <div class="ms-3">

            <h5 class="mb-0 fw-bold">

                @yield('page-title','Dashboard')

            </h5>

            <small class="text-muted">

                Sistema de Gestión de Usuarios

            </small>

        </div>

        <div class="ms-auto">

            <div class="dropdown">

                <button
                    class="profile-button dropdown-toggle"
                    data-bs-toggle="dropdown">

                    <img
                        class="avatar-img avatar-sm"
                        src="{{ asset('assets/images/avatar/avatar.jpg') }}"
                        alt="avatar">

                    <span class="d-none d-md-inline">

                        {{ Auth::user()->name }}

                    </span>

                </button>

                <ul class="dropdown-menu dropdown-menu-end">

                    <li>

                        <span class="dropdown-item-text">

                            {{ Auth::user()->email }}

                        </span>

                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>

                        <form
                            method="POST"
                            action="{{ route('logout') }}">

                            @csrf

                            <button
                                type="submit"
                                class="dropdown-item">

                                <i class="bi bi-box-arrow-right me-2"></i>

                                Cerrar sesión

                            </button>

                        </form>

                    </li>

                </ul>

            </div>

        </div>

    </div>

</nav>