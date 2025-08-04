<div class="container-fluid sticky-top bg-white shadow-sm">
    <div class="container">
        <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 py-lg-0">
            <a href="{{ url('/') }}" class="navbar-brand">
                <h1 class="m-0 text-uppercase text-primary">
                    <i class="fa fa-clinic-medical mr-2"></i>SIMA
                </h1>
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse"
                aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="{{ route('landing') }}"
                        class="nav-item nav-link {{ request()->is('landing') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('about') }}"
                        class="nav-item nav-link {{ request()->is('about') ? 'active' : '' }}">Tentang</a>
                    <a href="{{ route('service') }}"
                        class="nav-item nav-link {{ request()->is('service') ? 'active' : '' }}">Pelayanan</a>
                    <a href="{{ route('contact') }}"
                        class="nav-item nav-link {{ request()->is('contact') ? 'active' : '' }}">Kontak</a>
                    @guest
                        <a href="{{ route('login') }}"
                            class="nav-item nav-link {{ request()->is('login') ? 'active' : '' }}">Login</a>
                        <a href="{{ route('register') }}"
                            class="nav-item nav-link {{ request()->is('register') ? 'active' : '' }}">Register</a>
                    @endguest
                    @auth
                        @role('pasien')
                            <a href="{{ route('jadwal') }}"
                                class="nav-item nav-link {{ request()->is('jadwal') ? 'active' : '' }}">Jadwal</a>
                            <a href="{{ route('history') }}"
                                class="nav-item nav-link {{ request()->is('history') ? 'active' : '' }}">History</a>
                        @endrole
                    @endauth
                </div>
                @auth
                    @role('pasien')
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item dropdown">
                                <button class="btn btn-outline-primary dropdown-toggle d-flex align-items-center" type="button"
                                    id="profileDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <div class="d-flex gap-2 align-items-center">
                                        @if (auth()->user()->img_user)
                                            <img src="{{ Storage::url(auth()->user()->img_user) }}" class="rounded-circle mr-2"
                                                alt="User Image" style="width: 35px; height: 35px; object-fit: cover;">
                                        @else
                                            <img src="{{ asset('backend-assets/media/logos/null-data.png') }}"
                                                class="rounded-circle mr-2" alt="Default Image"
                                                style="width: 35px; height: 35px; object-fit: cover;">
                                        @endif
                                        <span class="d-none d-lg-inline text-dark">
                                            Hai,
                                            {{ strlen(auth()->user()->name) > 6 ? ucfirst(strtolower(substr(auth()->user()->name, 0, 6))) . '..' : ucfirst(strtolower(auth()->user()->name)) }}
                                        </span>
                                    </div>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="profileDropdown">
                                    <a class="dropdown-item d-flex align-items-center" href="{{ route('profile-pasien') }}">
                                        <i class="fa fa-user text-muted" style="margin-right: 15px;"></i> Profile
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa fa-sign-out-alt text-muted" style="margin-right: 15px;"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        </ul>
                    @endrole
                @endauth
            </div>
        </nav>
    </div>
</div>
