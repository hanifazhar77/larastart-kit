<header class="navbar navbar-expand-md d-none d-lg-flex d-print-none">
    <div class="container-xl">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
            aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="navbar-nav flex-row order-md-last ms-auto">
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown"
                    aria-label="Open user menu">
                    <span class="avatar avatar-sm bg-primary text-white">
                        @auth
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        @else
                            GU
                        @endauth
                    </span>
                    <div class="d-none d-xl-block ps-2">
                        <div>
                            @auth
                                {{ Auth::user()->name }}
                            @else
                                Guest
                            @endauth
                        </div>
                        <div class="mt-1 small text-secondary">
                            @auth
                                {{ Auth::user()->email }}
                            @else
                                Not signed in
                            @endauth
                        </div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="ti ti-logout me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="collapse navbar-collapse" id="navbar-menu">
        </div>
    </div>
</header>
