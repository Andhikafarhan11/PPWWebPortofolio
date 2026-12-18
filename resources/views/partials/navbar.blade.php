<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">Portofolio</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            {{-- Menu Navigasi Kiri --}}
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('projects.*') ? 'active fw-semibold' : '' }}" href="{{ route('projects.index') }}">Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active fw-semibold' : '' }}" href="{{ route('about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('education') ? 'active fw-semibold' : '' }}" href="{{ route('education') }}">Education</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active fw-semibold' : '' }}" href="{{ route('contact') }}">Contact</a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('post.dashboard') || request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('post.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('post.categories.*') ? 'active fw-semibold' : '' }}" href="{{ route('post.categories.index') }}">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('post.contacts.*') ? 'active fw-semibold' : '' }}" href="{{ route('post.contacts.index') }}">Messages</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('post.profile.saya') ? 'active fw-semibold' : '' }}" href="{{ route('post.profile.saya') }}">Profile Saya</a>
                    </li>
                @endauth
            </ul>

            {{-- Informasi User & Tombol Login/Logout Kanan --}}
            <div class="d-flex align-items-center gap-3">
                @auth
                    <span class="text-light small">
                        Halo, <strong>{{ Auth::user()->name }}</strong>
                    </span>

                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm px-3">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
