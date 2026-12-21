<div id="layoutSidenav_nav">
    <nav class="sidenav shadow-right sidenav-light">
        <div class="sidenav-menu">
            <div class="nav accordion" id="accordionSidenav">
                
                <!-- Görünüm Menüsü -->
<div class="sidenav-menu-heading">Görünüm</div>

<a class="nav-link {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}" href="{{ route('admin.sliders.index') }}">
    <div class="nav-link-icon"><i data-feather="sliders"></i></div>
    Slider Yönetimi
</a>
                
                <!-- Sistem Menüsü -->
                <div class="sidenav-menu-heading">Sistem</div>
                
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <div class="nav-link-icon"><i data-feather="activity"></i></div>
                    Dashboard
                </a>

                <a class="nav-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}" href="{{ route('admin.media.index') }}">
                    <div class="nav-link-icon"><i data-feather="image"></i></div>
                    Ortamlar
                </a>

                <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                    <div class="nav-link-icon"><i data-feather="settings"></i></div>
                    Site Ayarları
                </a>

            </div>
        </div>
        
        <!-- Sidebar Alt Kısım -->
        <div class="sidenav-footer">
            <div class="sidenav-footer-content">
                <div class="sidenav-footer-subtitle">Giriş Yapan:</div>
                <div class="sidenav-footer-title">{{ Auth::user()->name ?? 'Admin' }}</div>
            </div>
        </div>
    </nav>
</div>