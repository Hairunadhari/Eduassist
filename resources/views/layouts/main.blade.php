<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title') | EduAssist</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <link href="{{ asset('css/eduassist.css') }}"
          rel="stylesheet">

    @stack('styles')
</head>

<body>

<aside class="sidebar">

    <div class="brand">

        <div class="brand-icon">
            <i class="bi bi-mortarboard-fill"></i>
        </div>

        <div>
            <h5>EduAssist</h5>
            <small>Education Management</small>
        </div>

    </div>

    <div class="menu-label">WORKSPACE</div>

    <nav>

        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

            <i class="bi bi-grid-1x2"></i>
            Dashboard

        </a>

        <a href="{{ route('applications.index') }}"
           class="nav-link {{ request()->routeIs('applications.index', 'applications.show', 'applications.edit') ? 'active' : '' }}">

            <i class="bi bi-folder2-open"></i>
            Pengajuan Bantuan

        </a>

        @if(auth()->user()->role === 'student')

            <a href="{{ route('applications.create') }}"
               class="nav-link {{ request()->routeIs('applications.create') ? 'active' : '' }}">

                <i class="bi bi-plus-square"></i>
                Buat Pengajuan

            </a>

        @endif

        @if(in_array(auth()->user()->role, ['operator', 'assessor']))

            <a href="{{ route('assessments.index') }}"
               class="nav-link {{ request()->routeIs('assessments.*') ? 'active' : '' }}">

                <i class="bi bi-bar-chart"></i>
                Hasil Penilaian

            </a>

        @endif

        @if(auth()->user()->role === 'assessor')

            <a href="{{ route('surveys.index') }}"
               class="nav-link {{ request()->routeIs('surveys.*') ? 'active' : '' }}">

                <i class="bi bi-house-door"></i>
                Survei Rumah

            </a>

        @endif

    </nav>

    <div class="sidebar-footer">

        <div class="user-panel">

            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="overflow-hidden">

                <div class="fw-semibold text-truncate">
                    {{ auth()->user()->name }}
                </div>

                <small class="text-white-50">
                    {{ ucfirst(auth()->user()->role) }}
                </small>

            </div>

        </div>

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button class="btn btn-outline-light w-100">
                <i class="bi bi-box-arrow-right me-2"></i>
                Keluar
            </button>

        </form>

    </div>

</aside>

<div class="main-wrapper">

    <header class="topbar">

        <div>

            <small class="text-muted">
                Workspace / @yield('title')
            </small>

            <h5 class="fw-bold mb-0 mt-1">
                @yield('title')
            </h5>

        </div>

        <div class="d-flex align-items-center gap-3">

            <div class="text-end d-none d-md-block">

                <div class="fw-semibold">
                    {{ auth()->user()->name }}
                </div>

                <small class="text-muted">
                    {{ ucfirst(auth()->user()->role) }}
                </small>

            </div>

            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

        </div>

    </header>

    <main class="main-content">

        @foreach(['success', 'warning', 'error'] as $type)

            @if(session($type))

                <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }} alert-dismissible fade show">

                    {{ session($type) }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>

            @endif

        @endforeach

        @if($errors->any())

            <div class="alert alert-danger">

                <strong>Terjadi kesalahan:</strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        @yield('content')

        <footer class="text-center text-muted small mt-5">
            &copy; {{ date('Y') }} EduAssist.
            Education Assistance Management System.
        </footer>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>