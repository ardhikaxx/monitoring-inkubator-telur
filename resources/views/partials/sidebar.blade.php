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

<!-- Desktop & Tablet Sidebar -->
<aside class="ds-sidebar d-none d-md-flex flex-column" id="dsSidebar" aria-label="Sidebar Navigasi">
    @include('partials.sidebar-content', ['navItems' => $navItems])
</aside>

<!-- Mobile Floating Capsule Navbar -->
<nav class="ds-mobile-capsule-nav d-md-none" aria-label="Navigasi Mobile">
    @foreach ($navItems as $item)
        <a href="{{ $item['href'] }}"
           class="ds-capsule-link {{ $item['active'] ? 'is-active' : '' }}"
           @if ($item['active']) aria-current="page" @endif>
            <i class="bi {{ $item['icon'] }} ds-capsule-icon" aria-hidden="true"></i>
            <span class="ds-capsule-label">{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>
