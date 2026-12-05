<header class="ds-navbar d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-2 gap-md-3 min-w-0">
        <!-- Mobile Offcanvas Hamburger Trigger -->
        <button class="btn ds-icon-btn d-md-none"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileSidebarOffcanvas"
                aria-controls="mobileSidebarOffcanvas"
                aria-label="Buka menu navigasi">
            <i class="bi bi-list fs-4" aria-hidden="true"></i>
        </button>

        <!-- Tablet / Desktop Collapse Toggle -->
        <button class="btn ds-icon-btn d-none d-md-inline-flex"
                type="button"
                id="sidebarCollapseBtn"
                aria-label="Perkecil atau perluas sidebar"
                title="Ubah ukuran sidebar">
            <i class="bi bi-layout-sidebar-inset fs-5" aria-hidden="true"></i>
        </button>

        <div class="min-w-0">
            <h1 class="ds-page-title mb-0 text-truncate">@yield('page-title', 'Dashboard Monitoring')</h1>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 gap-lg-3 flex-shrink-0">
        <!-- Last Update Timestamp -->
        <div class="ds-last-update d-none d-xl-flex align-items-center gap-2" title="Waktu pembaruan data terakhir">
            <i class="bi bi-clock text-muted" aria-hidden="true"></i>
            <div class="lh-1">
                <span class="ds-update-caption d-block">Pembaruan terakhir</span>
                <span class="ds-update-time js-last-update-time">05 Des 2026, 23:05:00</span>
            </div>
        </div>

        <!-- User Profile Dropdown -->
        <div class="dropdown">
            <button class="btn ds-profile-btn dropdown-toggle d-flex align-items-center gap-2"
                    type="button"
                    id="userProfileDropdown"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-label="Menu Profil Pengguna">
                <span class="ds-avatar" aria-hidden="true">
                    <i class="bi bi-person-fill"></i>
                </span>
                <span class="d-none d-lg-inline ds-profile-name">Operator</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end ds-dropdown-menu" aria-labelledby="userProfileDropdown">
                <li class="px-3 py-2 border-bottom">
                    <div class="fw-semibold text-dark small">Peternak Bebek #01</div>
                    <div class="text-muted ds-xs-text">Mode Preview Front-End</div>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('dashboard') }}#status-perangkat">
                        <i class="bi bi-cpu text-muted" aria-hidden="true"></i>
                        <span>Detail Perangkat ESP32</span>
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('pengaturan') }}">
                        <i class="bi bi-sliders text-muted" aria-hidden="true"></i>
                        <span>Pengaturan Ambang Batas</span>
                    </a>
                </li>
                <li>
                    <button type="button" class="dropdown-item d-flex align-items-center gap-2 js-toggle-simulation">
                        <i class="bi bi-pause-circle text-muted js-sim-toggle-icon" aria-hidden="true"></i>
                        <span class="js-sim-toggle-text">Jeda Simulasi Live</span>
                    </button>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <button type="button" class="dropdown-item text-danger d-flex align-items-center gap-2 js-logout-trigger">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                        <span>Logout</span>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</header>
