<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - NOVA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-shell" id="appShell">
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <aside class="sidebar-app" id="sidebarApp">
            <div class="sidebar-brand">
                <div class="logo-badge logo-badge-img">
                    <img src="{{ asset('images/logo-nova.png') }}" alt="NOVA">
                </div>
                <div class="brand-text-group">
                    <span class="brand-text">NOVA</span>
                    <span class="brand-subtext">Oremus Attendance</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-section-title">Menu Utama</div>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span class="nav-label">Dashboard</span>
                </a>
                <div class="nav-section-title">Administrasi</div>
                <a href="#userManagementMenu" class="nav-link dropdown-toggle {{ request()->routeIs('user-management.*') ? 'active' : '' }}"
                   data-bs-toggle="collapse" role="button"
                   aria-expanded="{{ request()->routeIs('user-management.*') ? 'true' : 'false' }}">
                    <i class="bi bi-people"></i>
                    <span class="nav-label">User Management</span>
                </a>
                <div class="collapse {{ request()->routeIs('user-management.*') ? 'show' : '' }}" id="userManagementMenu">
                    <a href="{{ route('user-management.users.index') }}" class="nav-link {{ request()->routeIs('user-management.users.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge"></i>
                        <span class="nav-label">Master Pengguna</span>
                    </a>
                    <a href="{{ route('user-management.roles.index') }}" class="nav-link {{ request()->routeIs('user-management.roles.*') ? 'active' : '' }}">
                        <i class="bi bi-shield-check"></i>
                        <span class="nav-label">Master Role</span>
                    </a>
                    <a href="{{ route('user-management.permissions.index') }}" class="nav-link {{ request()->routeIs('user-management.permissions.*') ? 'active' : '' }}">
                        <i class="bi bi-key"></i>
                        <span class="nav-label">Master Permission</span>
                    </a>
                </div>

                <a href="#dataMasterMenu" class="nav-link dropdown-toggle {{ request()->routeIs('data-master.*') || request()->routeIs('master-karyawan.*') ? 'active' : '' }}"
                   data-bs-toggle="collapse" role="button"
                   aria-expanded="{{ request()->routeIs('data-master.*') || request()->routeIs('master-karyawan.*') ? 'true' : 'false' }}">
                    <i class="bi bi-diagram-3"></i>
                    <span class="nav-label">Data Master</span>
                </a>
                <div class="collapse {{ request()->routeIs('data-master.*') || request()->routeIs('master-karyawan.*') ? 'show' : '' }}" id="dataMasterMenu">
                    <a href="{{ route('master-karyawan.index') }}" class="nav-link {{ request()->routeIs('master-karyawan.*') ? 'active' : '' }}">
                        <i class="bi bi-person-workspace"></i>
                        <span class="nav-label">Master Karyawan</span>
                    </a>
                    <a href="{{ route('data-master.perusahaans.index') }}" class="nav-link {{ request()->routeIs('data-master.perusahaans.*') ? 'active' : '' }}">
                        <i class="bi bi-building"></i>
                        <span class="nav-label">Master Perusahaan</span>
                    </a>
                    <a href="{{ route('data-master.lokasi-kerja.index') }}" class="nav-link {{ request()->routeIs('data-master.lokasi-kerja.*') ? 'active' : '' }}">
                        <i class="bi bi-geo-alt"></i>
                        <span class="nav-label">Master Lokasi Kerja</span>
                    </a>
                    <a href="{{ route('data-master.jam-kerja.index') }}" class="nav-link {{ request()->routeIs('data-master.jam-kerja.*') ? 'active' : '' }}">
                        <i class="bi bi-clock"></i>
                        <span class="nav-label">Master Jam Kerja</span>
                    </a>
                </div>

                <a href="#absensiMenu" class="nav-link dropdown-toggle {{ request()->routeIs('absensi.*') || request()->routeIs('pekerjaan-harian.*') ? 'active' : '' }}"
                   data-bs-toggle="collapse" role="button"
                   aria-expanded="{{ request()->routeIs('absensi.*') || request()->routeIs('pekerjaan-harian.*') ? 'true' : 'false' }}">
                    <i class="bi bi-camera"></i>
                    <span class="nav-label">Absensi</span>
                </a>
                <div class="collapse {{ request()->routeIs('absensi.*') || request()->routeIs('pekerjaan-harian.*') ? 'show' : '' }}" id="absensiMenu">
                    <a href="{{ route('absensi.index') }}" class="nav-link {{ request()->routeIs('absensi.*') ? 'active' : '' }}">
                        <i class="bi bi-camera"></i>
                        <span class="nav-label">Absensi</span>
                    </a>
                    <a href="{{ route('pekerjaan-harian.index') }}" class="nav-link {{ request()->routeIs('pekerjaan-harian.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-text"></i>
                        <span class="nav-label">Pekerjaan Harian</span>
                    </a>
                </div>
            </nav>

            <div class="sidebar-user dropdown">
                <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <div class="avatar-circle">{{ strtoupper(substr(auth()->user()->nama_karyawan, 0, 1)) }}</div>
                    <div class="user-meta">
                        <div class="name">{{ auth()->user()->nama_karyawan }}</div>
                        <div class="role">{{ auth()->user()->role->name ?? 'Tanpa Role' }}</div>
                    </div>
                </a>
                <ul class="dropdown-menu w-100">
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </aside>

        <div class="app-main">
            <header class="topbar-app">
                <div class="d-flex align-items-center gap-3">
                    <button class="sidebar-toggle-btn" id="sidebarToggleBtn" type="button">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h5 class="page-title">@yield('title', 'Dashboard')</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="d-none d-md-inline text-muted small">NRK: {{ auth()->user()->nrk }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-logout">
                            <i class="bi bi-box-arrow-right"></i>
                            <span class="d-none d-md-inline">Logout</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="app-content">
                @if (session('status'))
                    <div class="alert alert-success d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle"></i> {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            const shell = document.getElementById('appShell');
            const sidebar = document.getElementById('sidebarApp');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const isMobile = () => window.innerWidth < 992;

            toggleBtn.addEventListener('click', function () {
                if (isMobile()) {
                    sidebar.classList.toggle('show-mobile');
                    backdrop.classList.toggle('show');
                } else {
                    shell.classList.toggle('sidebar-collapsed');
                }
            });

            backdrop.addEventListener('click', function () {
                sidebar.classList.remove('show-mobile');
                backdrop.classList.remove('show');
            });
        })();
    </script>
</body>
</html>
