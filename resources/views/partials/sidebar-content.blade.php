@php
    $navItems = [
        [
            'href' => route('dashboard'),
            'active' => request()->routeIs('dashboard'),
            'label' => 'Dashboard',
            'icon' => 'bi-grid-1x2-fill',
        ],
        [
            'href' => route('monitoring.riwayat'),
            'active' => request()->routeIs('monitoring.riwayat'),
            'label' => 'Riwayat Monitoring',
            'icon' => 'bi-clock-history',
        ],
        [
            'href' => route('pengaturan'),
            'active' => request()->routeIs('pengaturan'),
            'label' => 'Pengaturan',
            'icon' => 'bi-gear',
        ],
    ];
@endphp

<div class="ds-sidebar-inner d-flex flex-column h-100">
    <!-- Brand Identity -->
    <div class="ds-brand d-flex align-items-center justify-content-between">
        <a href="{{ route('dashboard') }}" class="ds-brand-link d-flex align-items-center text-decoration-none">
            <div class="ds-brand-logo" aria-hidden="true">
                <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="36" height="36" rx="10" fill="#D15102"/>
                    <path d="M18 7.5C13.8 7.5 10.5 14.2 10.5 19.8C10.5 24.4 13.85 27.5 18 27.5C22.15 27.5 25.5 24.4 25.5 19.8C25.5 14.2 22.2 7.5 18 7.5Z" fill="#FFFFFF"/>
                    <path d="M14.2 19.8C14.2 17.6 15.2 14.9 16.5 13.1" stroke="#D15102" stroke-width="1.8" stroke-linecap="round"/>
                    <circle cx="23.5" cy="12" r="2.5" fill="#F07529" stroke="#FFFFFF" stroke-width="1.4"/>
                </svg>
            </div>
            <div class="ds-brand-text ms-2">
                <span class="ds-brand-name d-block">Sistem Monitoring</span>
                <span class="ds-brand-sub d-block">Inkubator Telur Bebek Berbasis IoT</span>
            </div>
        </a>

        @if (! empty($isOffcanvas))
            <button type="button" class="btn-close btn-close-white ds-offcanvas-close" data-bs-dismiss="offcanvas" aria-label="Tutup Menu"></button>
        @endif
    </div>

    <!-- Navigation Menu -->
    <nav class="ds-nav flex-grow-1" aria-label="Navigasi Utama">
        <ul class="nav flex-column ds-nav-list">
            @foreach ($navItems as $item)
                <li class="nav-item">
                    <a href="{{ $item['href'] }}"
                       class="nav-link ds-nav-link {{ $item['active'] ? 'is-active' : '' }}"
                       title="{{ $item['label'] }}"
                       @if ($item['active']) aria-current="page" @endif>
                        <i class="bi {{ $item['icon'] }} ds-nav-icon" aria-hidden="true"></i>
                        <span class="ds-nav-label">{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <!-- Bottom Logout -->
    <div class="ds-sidebar-footer mt-auto">
        <button type="button" class="btn ds-logout-btn w-100 js-logout-trigger" title="Logout">
            <i class="bi bi-box-arrow-right ds-nav-icon" aria-hidden="true"></i>
            <span class="ds-nav-label">Logout</span>
        </button>
    </div>
</div>
