<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIM Perawatan Lab')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div class="container-fluid app-shell">
        <div class="row">
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="brand">
                    <h4><i class="bi bi-laptop"></i> LAB MONITOR</h4>
                    <small>SIM Perawatan Lab</small>
                </div>
                <nav class="nav flex-column mt-2">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house"></i> Home
                    </a>
                    <a href="{{ route('items.index') }}" class="nav-link {{ request()->routeIs('items.index') ? 'active' : '' }}">
                        <i class="bi bi-box"></i> Data Perangkat
                    </a>
                    <a href="{{ route('items.create') }}" class="nav-link {{ request()->routeIs('items.create') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle"></i> Input Perangkat
                    </a>
                    <a href="{{ route('maintenances.create') }}" class="nav-link {{ request()->routeIs('maintenances.create') ? 'active' : '' }}">
                        <i class="bi bi-tools"></i> Input Perawatan
                    </a>
                    <a href="{{ route('maintenances.index') }}" class="nav-link {{ request()->routeIs('maintenances.index') ? 'active' : '' }}">
                        <i class="bi bi-list"></i> Data Perawatan
                    </a>
                    <div class="logout">
                        <a href="{{ route('logout') }}" class="nav-link">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </div>
                </nav>
            </div>

            <div class="col-md-9 col-lg-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>@yield('page-title', 'Dashboard')</h2>
                    <span class="text-muted">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

</body>
</html>
