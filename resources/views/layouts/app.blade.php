<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - NOVA</title>
    <script>
        (function () {
            try {
                var pref = localStorage.getItem('theme') || 'system';
                var applied = pref === 'system'
                    ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                    : pref;
                document.documentElement.setAttribute('data-bs-theme', applied);
                document.documentElement.setAttribute('data-theme-pref', pref);
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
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

            <div class="sidebar-nav-wrap">
                <nav class="sidebar-nav" id="sidebarNav">
                <div class="nav-section-title">Menu Utama</div>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span class="nav-label">Dashboard</span>
                </a>
                @canany(['users.view', 'roles.view', 'permissions.view'])
                <div class="nav-section-title">Administrasi</div>
                <a href="#userManagementMenu" class="nav-link dropdown-toggle {{ request()->routeIs('user-management.*') ? 'active' : '' }}"
                   data-bs-toggle="collapse" role="button"
                   aria-expanded="{{ request()->routeIs('user-management.*') ? 'true' : 'false' }}">
                    <i class="bi bi-people"></i>
                    <span class="nav-label">User Management</span>
                </a>
                <div class="collapse {{ request()->routeIs('user-management.*') ? 'show' : '' }}" id="userManagementMenu">
                    @can('users.view')
                    <a href="{{ route('user-management.users.index') }}" class="nav-link {{ request()->routeIs('user-management.users.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge"></i>
                        <span class="nav-label">Master Pengguna</span>
                    </a>
                    @endcan
                    @can('roles.view')
                    <a href="{{ route('user-management.roles.index') }}" class="nav-link {{ request()->routeIs('user-management.roles.*') ? 'active' : '' }}">
                        <i class="bi bi-shield-check"></i>
                        <span class="nav-label">Master Role</span>
                    </a>
                    @endcan
                    @can('permissions.view')
                    <a href="{{ route('user-management.permissions.index') }}" class="nav-link {{ request()->routeIs('user-management.permissions.*') ? 'active' : '' }}">
                        <i class="bi bi-key"></i>
                        <span class="nav-label">Master Permission</span>
                    </a>
                    @endcan
                </div>
                @endcanany

                @canany(['master-karyawan.view', 'perusahaans.view', 'lokasi-kerja.view', 'jam-kerja.view'])
                <a href="#dataMasterMenu" class="nav-link dropdown-toggle {{ request()->routeIs('data-master.*') || request()->routeIs('master-karyawan.*') ? 'active' : '' }}"
                   data-bs-toggle="collapse" role="button"
                   aria-expanded="{{ request()->routeIs('data-master.*') || request()->routeIs('master-karyawan.*') ? 'true' : 'false' }}">
                    <i class="bi bi-diagram-3"></i>
                    <span class="nav-label">Data Master</span>
                </a>
                <div class="collapse {{ request()->routeIs('data-master.*') || request()->routeIs('master-karyawan.*') ? 'show' : '' }}" id="dataMasterMenu">
                    @can('master-karyawan.view')
                    <a href="{{ route('master-karyawan.index') }}" class="nav-link {{ request()->routeIs('master-karyawan.*') ? 'active' : '' }}">
                        <i class="bi bi-person-workspace"></i>
                        <span class="nav-label">Master Karyawan</span>
                    </a>
                    @endcan
                    @can('perusahaans.view')
                    <a href="{{ route('data-master.perusahaans.index') }}" class="nav-link {{ request()->routeIs('data-master.perusahaans.*') ? 'active' : '' }}">
                        <i class="bi bi-building"></i>
                        <span class="nav-label">Master Perusahaan</span>
                    </a>
                    @endcan
                    @can('lokasi-kerja.view')
                    <a href="{{ route('data-master.lokasi-kerja.index') }}" class="nav-link {{ request()->routeIs('data-master.lokasi-kerja.*') ? 'active' : '' }}">
                        <i class="bi bi-geo-alt"></i>
                        <span class="nav-label">Master Lokasi Kerja</span>
                    </a>
                    @endcan
                    @can('jam-kerja.view')
                    <a href="{{ route('data-master.jam-kerja.index') }}" class="nav-link {{ request()->routeIs('data-master.jam-kerja.*') ? 'active' : '' }}">
                        <i class="bi bi-clock"></i>
                        <span class="nav-label">Master Jam Kerja</span>
                    </a>
                    @endcan
                </div>
                @endcanany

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
                <div class="sidebar-scrollbar d-none" id="sidebarScrollbar" aria-hidden="true">
                    <div class="sidebar-scrollbar-thumb" id="sidebarScrollbarThumb"></div>
                </div>
            </div>
        </aside>

        <div class="app-main">
            <header class="topbar-app">
                <div class="d-flex align-items-center gap-3 flex-grow-1 min-w-0">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <button class="sidebar-toggle-btn" id="sidebarToggleBtn" type="button" aria-label="Toggle sidebar">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="18" height="18" x="3" y="3" rx="2"></rect>
                                <path d="M9 3v18"></path>
                            </svg>
                        </button>
                        <span class="topbar-divider" aria-hidden="true"></span>

                        @hasSection('inline_header')
                        @else
                        <div class="topbar-page-info">
                            <h1 class="topbar-page-title">@yield('title', 'Dashboard')</h1>
                            <nav class="topbar-breadcrumb" aria-label="breadcrumb">
                                <a href="{{ route('dashboard') }}">Home</a>
                                <span class="topbar-breadcrumb-sep">/</span>
                                <span class="topbar-breadcrumb-current">@yield('title', 'Dashboard')</span>
                            </nav>
                        </div>
                        @endif
                    </div>

                    <button type="button" class="topbar-search" id="cmdkTrigger">
                        <svg class="topbar-search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                        <span class="topbar-search-placeholder">Search</span>
                        <kbd class="topbar-search-kbd">Ctrl K</kbd>
                    </button>
                </div>

                @php
                    $namaParts = preg_split('/\s+/', trim(auth()->user()->nama_karyawan ?? 'U'));
                    $userInitials = count($namaParts) >= 2
                        ? mb_strtoupper(mb_substr($namaParts[0], 0, 1) . mb_substr($namaParts[1], 0, 1))
                        : mb_strtoupper(mb_substr($namaParts[0], 0, 2));
                @endphp

                <div class="d-flex align-items-center gap-3">
                    <div class="dropdown theme-switcher">
                        <button type="button" class="icon-btn" id="themeMenuBtn" data-bs-toggle="dropdown" aria-expanded="false" title="Ganti tema">
                            <svg class="theme-icon theme-icon-light" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="4"></circle>
                                <path d="M12 2v2"></path>
                                <path d="M12 20v2"></path>
                                <path d="m4.93 4.93 1.41 1.41"></path>
                                <path d="m17.66 17.66 1.41 1.41"></path>
                                <path d="M2 12h2"></path>
                                <path d="M20 12h2"></path>
                                <path d="m6.34 17.66-1.41 1.41"></path>
                                <path d="m19.07 4.93-1.41 1.41"></path>
                            </svg>
                            <svg class="theme-icon theme-icon-dark" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
                            </svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end theme-menu" aria-labelledby="themeMenuBtn">
                            <li>
                                <button type="button" class="dropdown-item theme-option" data-theme-value="light">
                                    <i class="bi bi-sun-fill"></i>
                                    <span>Light</span>
                                    <i class="bi bi-check-lg theme-check"></i>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item theme-option" data-theme-value="dark">
                                    <i class="bi bi-moon-stars-fill"></i>
                                    <span>Dark</span>
                                    <i class="bi bi-check-lg theme-check"></i>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item theme-option" data-theme-value="system">
                                    <i class="bi bi-circle-half"></i>
                                    <span>System</span>
                                    <i class="bi bi-check-lg theme-check"></i>
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="dropdown profile-dropdown">
                        <button type="button" class="profile-trigger" id="profileMenuBtn" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="avatar-circle avatar-sm">{{ $userInitials }}</div>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end profile-menu" aria-labelledby="profileMenuBtn">
                            <div class="profile-menu-header">
                                <div class="profile-menu-name">{{ auth()->user()->nama_karyawan }}</div>
                                <div class="profile-menu-subtitle">{{ auth()->user()->role->name ?? 'Tanpa Role' }} &middot; NRK {{ auth()->user()->nrk }}</div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item profile-logout-btn">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Sign out</span>
                                </button>
                            </form>
                        </div>
                    </div>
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

    <div class="cmdk-backdrop" id="cmdkBackdrop"></div>
    <div class="cmdk-modal" id="cmdkModal" role="dialog" aria-modal="true" aria-label="Pencarian menu">
        <div class="cmdk-box">
            <div class="cmdk-input-wrap">
                <svg class="cmdk-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.3-4.3"></path>
                </svg>
                <input type="text" class="cmdk-input" id="cmdkInput" placeholder="Type a command or search...">
                <button type="button" class="cmdk-close" id="cmdkClose" aria-label="Tutup">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="cmdk-results-wrap">
                <div class="cmdk-results" id="cmdkResults">
                <div class="cmdk-group">
                    <div class="cmdk-group-title">Menu Utama</div>
                    <a href="{{ route('dashboard') }}" class="cmdk-item" data-label="dashboard">
                        <i class="bi bi-arrow-right-short"></i> Dashboard
                    </a>
                </div>

                <div class="cmdk-group">
                    <div class="cmdk-group-title">Absensi</div>
                    <a href="{{ route('absensi.index') }}" class="cmdk-item" data-label="absensi check-in check-out">
                        <i class="bi bi-arrow-right-short"></i> Absensi
                    </a>
                    <a href="{{ route('pekerjaan-harian.index') }}" class="cmdk-item" data-label="pekerjaan harian laporan">
                        <i class="bi bi-arrow-right-short"></i> Pekerjaan Harian
                    </a>
                </div>

                <div class="cmdk-group">
                    <div class="cmdk-group-title">Administrasi</div>
                    <a href="{{ route('user-management.users.index') }}" class="cmdk-item" data-label="master pengguna users user management">
                        <i class="bi bi-arrow-right-short"></i> Master Pengguna
                    </a>
                    <a href="{{ route('user-management.roles.index') }}" class="cmdk-item" data-label="master role roles">
                        <i class="bi bi-arrow-right-short"></i> Master Role
                    </a>
                    <a href="{{ route('user-management.permissions.index') }}" class="cmdk-item" data-label="master permission permissions">
                        <i class="bi bi-arrow-right-short"></i> Master Permission
                    </a>
                </div>

                <div class="cmdk-group">
                    <div class="cmdk-group-title">Data Master</div>
                    <a href="{{ route('master-karyawan.index') }}" class="cmdk-item" data-label="master karyawan">
                        <i class="bi bi-arrow-right-short"></i> Master Karyawan
                    </a>
                    <a href="{{ route('data-master.perusahaans.index') }}" class="cmdk-item" data-label="master perusahaan perusahaans">
                        <i class="bi bi-arrow-right-short"></i> Master Perusahaan
                    </a>
                    <a href="{{ route('data-master.lokasi-kerja.index') }}" class="cmdk-item" data-label="master lokasi kerja">
                        <i class="bi bi-arrow-right-short"></i> Master Lokasi Kerja
                    </a>
                    <a href="{{ route('data-master.jam-kerja.index') }}" class="cmdk-item" data-label="master jam kerja">
                        <i class="bi bi-arrow-right-short"></i> Master Jam Kerja
                    </a>
                </div>

                <div class="cmdk-empty d-none" id="cmdkEmpty">
                    <i class="bi bi-search"></i>
                    <p>Tidak ada hasil ditemukan</p>
                </div>
                </div>
                <div class="cmdk-scrollbar d-none" id="cmdkScrollbar" aria-hidden="true">
                    <div class="cmdk-scrollbar-thumb" id="cmdkScrollbarThumb"></div>
                </div>
            </div>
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

            // ===== Custom smooth overlay scrollbar untuk sidebar =====
            const sidebarNav = document.getElementById('sidebarNav');
            const sidebarScrollbar = document.getElementById('sidebarScrollbar');
            const sidebarScrollbarThumb = document.getElementById('sidebarScrollbarThumb');
            let sidebarScrollTimer = null;

            function updateSidebarScrollbar() {
                if (!sidebarNav || !sidebarScrollbar || !sidebarScrollbarThumb) return;
                const scrollHeight = sidebarNav.scrollHeight;
                const clientHeight = sidebarNav.clientHeight;

                if (scrollHeight <= clientHeight + 1) {
                    sidebarScrollbar.classList.add('d-none');
                    return;
                }

                sidebarScrollbar.classList.remove('d-none');
                const trackHeight = sidebarScrollbar.clientHeight;
                const thumbHeight = Math.max(24, (clientHeight / scrollHeight) * trackHeight);
                const maxScrollTop = scrollHeight - clientHeight;
                const maxThumbTop = Math.max(0, trackHeight - thumbHeight);
                const thumbTop = maxScrollTop > 0 ? (sidebarNav.scrollTop / maxScrollTop) * maxThumbTop : 0;

                sidebarScrollbarThumb.style.height = thumbHeight + 'px';
                sidebarScrollbarThumb.style.transform = 'translateY(' + thumbTop + 'px)';
            }

            if (sidebarNav && sidebar) {
                sidebarNav.addEventListener('scroll', function () {
                    updateSidebarScrollbar();
                    sidebar.classList.add('is-scrolling');
                    clearTimeout(sidebarScrollTimer);
                    sidebarScrollTimer = setTimeout(function () {
                        sidebar.classList.remove('is-scrolling');
                    }, 700);
                });

                sidebar.querySelectorAll('.collapse').forEach(function (collapseEl) {
                    collapseEl.addEventListener('shown.bs.collapse', updateSidebarScrollbar);
                    collapseEl.addEventListener('hidden.bs.collapse', updateSidebarScrollbar);
                });

                window.addEventListener('resize', updateSidebarScrollbar);
                requestAnimationFrame(updateSidebarScrollbar);

                if (sidebarScrollbarThumb && sidebarScrollbar) {
                    let isDragging = false;
                    let startY = 0;
                    let startScrollTop = 0;

                    sidebarScrollbarThumb.addEventListener('mousedown', function (e) {
                        e.preventDefault();
                        isDragging = true;
                        startY = e.clientY;
                        startScrollTop = sidebarNav.scrollTop;
                        sidebar.classList.add('is-dragging');
                    });

                    document.addEventListener('mousemove', function (e) {
                        if (!isDragging) return;
                        const trackHeight = sidebarScrollbar.clientHeight;
                        const thumbHeight = sidebarScrollbarThumb.offsetHeight;
                        const maxThumbTop = Math.max(1, trackHeight - thumbHeight);
                        const maxScrollTop = sidebarNav.scrollHeight - sidebarNav.clientHeight;
                        const deltaY = e.clientY - startY;
                        sidebarNav.scrollTop = startScrollTop + (deltaY / maxThumbTop) * maxScrollTop;
                    });

                    document.addEventListener('mouseup', function () {
                        if (!isDragging) return;
                        isDragging = false;
                        sidebar.classList.remove('is-dragging');
                    });
                }
            }
        })();
    </script>

    <script>
        (function () {
            // ===== Command palette (Ctrl+K / Cmd+K) =====
            const cmdkTrigger = document.getElementById('cmdkTrigger');
            const cmdkModal = document.getElementById('cmdkModal');
            const cmdkBackdrop = document.getElementById('cmdkBackdrop');
            const cmdkInput = document.getElementById('cmdkInput');
            const cmdkClose = document.getElementById('cmdkClose');
            const cmdkResults = document.getElementById('cmdkResults');
            const cmdkBox = cmdkModal ? cmdkModal.querySelector('.cmdk-box') : null;
            const cmdkScrollbar = document.getElementById('cmdkScrollbar');
            const cmdkScrollbarThumb = document.getElementById('cmdkScrollbarThumb');
            const cmdkEmpty = document.getElementById('cmdkEmpty');
            const cmdkGroups = cmdkResults ? cmdkResults.querySelectorAll('.cmdk-group') : [];
            let scrollHideTimer = null;

            function updateCmdkScrollbar() {
                if (!cmdkResults || !cmdkScrollbar || !cmdkScrollbarThumb) return;
                const scrollHeight = cmdkResults.scrollHeight;
                const clientHeight = cmdkResults.clientHeight;

                if (scrollHeight <= clientHeight + 1) {
                    cmdkScrollbar.classList.add('d-none');
                    return;
                }

                cmdkScrollbar.classList.remove('d-none');
                const trackHeight = cmdkScrollbar.clientHeight;
                const thumbHeight = Math.max(24, (clientHeight / scrollHeight) * trackHeight);
                const maxScrollTop = scrollHeight - clientHeight;
                const maxThumbTop = Math.max(0, trackHeight - thumbHeight);
                const thumbTop = maxScrollTop > 0 ? (cmdkResults.scrollTop / maxScrollTop) * maxThumbTop : 0;

                cmdkScrollbarThumb.style.height = thumbHeight + 'px';
                cmdkScrollbarThumb.style.transform = 'translateY(' + thumbTop + 'px)';
            }

            function openCmdk() {
                cmdkModal.classList.add('show');
                cmdkBackdrop.classList.add('show');
                document.body.classList.add('cmdk-open');
                cmdkInput.value = '';
                filterCmdk('');
                requestAnimationFrame(updateCmdkScrollbar);
                setTimeout(function () { cmdkInput.focus(); }, 10);
            }

            function closeCmdk() {
                cmdkModal.classList.remove('show');
                cmdkBackdrop.classList.remove('show');
                document.body.classList.remove('cmdk-open');
            }

            function filterCmdk(query) {
                const q = query.trim().toLowerCase();
                let anyVisible = false;

                cmdkGroups.forEach(function (group) {
                    let groupHasVisible = false;
                    group.querySelectorAll('.cmdk-item').forEach(function (item) {
                        const label = (item.dataset.label || item.textContent).toLowerCase();
                        const match = q === '' || label.includes(q);
                        item.classList.toggle('d-none', !match);
                        if (match) {
                            groupHasVisible = true;
                            anyVisible = true;
                        }
                    });
                    group.classList.toggle('d-none', !groupHasVisible);
                });

                if (cmdkEmpty) {
                    cmdkEmpty.classList.toggle('d-none', anyVisible);
                }

                requestAnimationFrame(updateCmdkScrollbar);
            }

            if (cmdkResults && cmdkBox) {
                cmdkResults.addEventListener('scroll', function () {
                    updateCmdkScrollbar();
                    cmdkBox.classList.add('is-scrolling');
                    clearTimeout(scrollHideTimer);
                    scrollHideTimer = setTimeout(function () {
                        cmdkBox.classList.remove('is-scrolling');
                    }, 700);
                });

                window.addEventListener('resize', updateCmdkScrollbar);

                if (cmdkScrollbarThumb && cmdkScrollbar) {
                    let isDragging = false;
                    let startY = 0;
                    let startScrollTop = 0;

                    cmdkScrollbarThumb.addEventListener('mousedown', function (e) {
                        e.preventDefault();
                        isDragging = true;
                        startY = e.clientY;
                        startScrollTop = cmdkResults.scrollTop;
                        cmdkBox.classList.add('is-dragging');
                    });

                    document.addEventListener('mousemove', function (e) {
                        if (!isDragging) return;
                        const trackHeight = cmdkScrollbar.clientHeight;
                        const thumbHeight = cmdkScrollbarThumb.offsetHeight;
                        const maxThumbTop = Math.max(1, trackHeight - thumbHeight);
                        const maxScrollTop = cmdkResults.scrollHeight - cmdkResults.clientHeight;
                        const deltaY = e.clientY - startY;
                        cmdkResults.scrollTop = startScrollTop + (deltaY / maxThumbTop) * maxScrollTop;
                    });

                    document.addEventListener('mouseup', function () {
                        if (!isDragging) return;
                        isDragging = false;
                        cmdkBox.classList.remove('is-dragging');
                    });
                }
            }

            if (cmdkTrigger && cmdkModal) {
                cmdkTrigger.addEventListener('click', openCmdk);
                cmdkClose.addEventListener('click', closeCmdk);
                cmdkBackdrop.addEventListener('click', closeCmdk);
                cmdkInput.addEventListener('input', function (e) {
                    filterCmdk(e.target.value);
                });

                document.addEventListener('keydown', function (e) {
                    const isK = e.key === 'k' || e.key === 'K';
                    if ((e.ctrlKey || e.metaKey) && isK) {
                        e.preventDefault();
                        if (cmdkModal.classList.contains('show')) {
                            closeCmdk();
                        } else {
                            openCmdk();
                        }
                    } else if (e.key === 'Escape' && cmdkModal.classList.contains('show')) {
                        closeCmdk();
                    }
                });
            }

            // ===== Theme switcher (light / dark / system) =====
            const themeOptions = document.querySelectorAll('.theme-option');
            const html = document.documentElement;

            function systemPrefersDark() {
                return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            }

            function applyTheme(pref) {
                const applied = pref === 'system' ? (systemPrefersDark() ? 'dark' : 'light') : pref;
                html.setAttribute('data-bs-theme', applied);
                html.setAttribute('data-theme-pref', pref);
                try { localStorage.setItem('theme', pref); } catch (e) {}

                themeOptions.forEach(function (opt) {
                    opt.classList.toggle('active', opt.dataset.themeValue === pref);
                });
            }

            themeOptions.forEach(function (opt) {
                opt.addEventListener('click', function () {
                    applyTheme(opt.dataset.themeValue);
                });
            });

            let savedPref = 'system';
            try { savedPref = localStorage.getItem('theme') || 'system'; } catch (e) {}
            applyTheme(savedPref);

            if (window.matchMedia) {
                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
                    let currentPref = 'system';
                    try { currentPref = localStorage.getItem('theme') || 'system'; } catch (e) {}
                    if (currentPref === 'system') {
                        applyTheme('system');
                    }
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
