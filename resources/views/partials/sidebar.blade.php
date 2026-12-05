<!-- Desktop & Tablet Sidebar -->
<aside class="ds-sidebar d-none d-md-flex flex-column" id="dsSidebar" aria-label="Sidebar Navigasi">
    @include('partials.sidebar-content', ['isOffcanvas' => false])
</aside>

<!-- Mobile Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start ds-offcanvas d-md-none"
     tabindex="-1"
     id="mobileSidebarOffcanvas"
     aria-labelledby="mobileSidebarLabel">
    <div class="visually-hidden" id="mobileSidebarLabel">Menu Navigasi Sistem Monitoring Inkubator Telur Bebek Berbasis IoT</div>
    @include('partials.sidebar-content', ['isOffcanvas' => true])
</div>
