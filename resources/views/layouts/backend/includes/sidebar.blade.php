<div id="layoutSidenav_nav">
    <nav class="sidenav shadow-right sidenav-light">
        <div class="sidenav-menu">
            <div class="nav accordion" id="accordionSidenav">

                <!-- 1. GENEL / SİSTEM -->
                <div class="sidenav-menu-heading">Sistem</div>
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <div class="nav-link-icon"><i data-feather="activity"></i></div>
                    Panel (Dashboard)
                </a>

                <!-- 2. İÇERİK YÖNETİMİ -->
                <div class="sidenav-menu-heading">İçerik Yönetimi</div>

                <!-- Sayfalar -->
                <a class="nav-link {{ request()->routeIs('pages.*') ? 'active' : 'collapsed' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapsePages" aria-expanded="{{ request()->routeIs('pages.*') ? 'true' : 'false' }}" aria-controls="collapsePages">
                    <div class="nav-link-icon"><i data-feather="file-text"></i></div>
                    Sayfalar
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ request()->routeIs('pages.*') ? 'show' : '' }}" id="collapsePages" data-bs-parent="#accordionSidenav">
                    <nav class="sidenav-menu-nested nav">
                        <a class="nav-link {{ request()->routeIs('pages.index') ? 'active' : '' }}" href="{{ route('pages.index') }}">Tüm Sayfalar</a>
                        <a class="nav-link {{ request()->routeIs('pages.create') ? 'active' : '' }}" href="{{ route('pages.create') }}">Yeni Ekle</a>
                    </nav>
                </div>

                <!-- Yazılar ve Kategoriler -->
                <a class="nav-link {{ request()->routeIs('posts.*', 'post-categories.*') ? 'active' : 'collapsed' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapsePosts" aria-expanded="{{ request()->routeIs('posts.*', 'post-categories.*') ? 'true' : 'false' }}" aria-controls="collapsePosts">
                    <div class="nav-link-icon"><i data-feather="edit-3"></i></div>
                    Yazılar
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ request()->routeIs('posts.*', 'post-categories.*') ? 'show' : '' }}" id="collapsePosts" data-bs-parent="#accordionSidenav">
                    <nav class="sidenav-menu-nested nav">
                        <a class="nav-link {{ request()->routeIs('posts.index', 'posts.edit', 'posts.update', 'posts.destroy') ? 'active' : '' }}" href="{{ route('posts.index') }}">Tüm Yazılar</a>
                        <a class="nav-link {{ request()->routeIs('posts.create', 'posts.store') ? 'active' : '' }}" href="{{ route('posts.create') }}">Yeni Yazı Ekle</a>
                        <a class="nav-link {{ request()->routeIs('post-categories.index', 'post-categories.edit', 'post-categories.update', 'post-categories.destroy') ? 'active' : '' }}" href="{{ route('post-categories.index') }}">Kategoriler</a>
                        <a class="nav-link {{ request()->routeIs('post-categories.create', 'post-categories.store') ? 'active' : '' }}" href="{{ route('post-categories.create') }}">Yeni Kategori Ekle</a>
                    </nav>
                </div>

                <!-- Formlar ve gelen yanıtlar -->
                <a class="nav-link {{ request()->routeIs('forms.*', 'form-submissions.*') ? 'active' : 'collapsed' }}" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseForms" aria-expanded="{{ request()->routeIs('forms.*', 'form-submissions.*') ? 'true' : 'false' }}" aria-controls="collapseForms">
                    <div class="nav-link-icon"><i data-feather="clipboard"></i></div>
                    Formlar
                    <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse {{ request()->routeIs('forms.*', 'form-submissions.*') ? 'show' : '' }}" id="collapseForms" data-bs-parent="#accordionSidenav">
                    <nav class="sidenav-menu-nested nav">
                        <a class="nav-link {{ request()->routeIs('forms.index', 'forms.edit', 'forms.update', 'forms.destroy') ? 'active' : '' }}" href="{{ route('forms.index') }}">Tüm Formlar</a>
                        <a class="nav-link {{ request()->routeIs('forms.create', 'forms.store') ? 'active' : '' }}" href="{{ route('forms.create') }}">Yeni Form Ekle</a>
                        <a class="nav-link {{ request()->routeIs('form-submissions.*', 'forms.submissions') ? 'active' : '' }}" href="{{ route('form-submissions.index') }}">Gelen Yanıtlar</a>
                    </nav>
                </div>

                <!-- 3. GÖRÜNÜM & TASARIM -->
                <div class="sidenav-menu-heading">Görünüm</div>
                <a class="nav-link {{ request()->routeIs('menus.*') ? 'active' : '' }}" href="{{ route('menus.index') }}">
                    <div class="nav-link-icon"><i data-feather="layout"></i></div>
                    Menü Yönetimi
                </a>

                <a class="nav-link {{ request()->routeIs('media.index') ? 'active' : '' }}" href="{{ route('media.index') }}">
                    <div class="nav-link-icon"><i class="fas fa-images"></i></div>
                    Ortam Kütüphanesi
                </a>

                <!-- 4. SİSTEM AYARLARI -->
                <div class="sidenav-menu-heading">Ayarlar</div>
                <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
                    <div class="nav-link-icon"><i data-feather="settings"></i></div>
                    Site Ayarları
                </a>

            </div>
        </div>

        <!-- Sidenav Footer -->
        <div class="sidenav-footer">
            <div class="sidenav-footer-content">
                <div class="sidenav-footer-subtitle">Oturum açan:</div>
                <div class="sidenav-footer-title">{{ Auth::user()->name ?? 'Yönetici' }}</div>
            </div>
        </div>
    </nav>
</div>
