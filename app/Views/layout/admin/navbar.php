<aside class="adm-sidebar">

    <div class="adm-brand">
        <a href="<?= base_url('admin') ?>" class="adm-brand-logo">
            <div class="adm-brand-icon">T</div>
            <div class="adm-brand-text">
                <p>Portal Berita</p>
                <span>Universitas Trisakti</span>
            </div>
        </a>
    </div>

    <nav class="adm-nav">

        <div class="adm-nav-label">Menu Utama</div>

        <a href="<?= base_url('admin/') ?>"
           class="<?= (uri_string() === 'admin/' || uri_string() === 'admin') ? 'active' : '' ?>">
            <span class="adm-nav-icon">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor">
                    <path d="M8 1L1 7h2v7h4v-4h2v4h4V7h2z"/>
                </svg>
            </span>
            Dashboard
        </a>

        <a href="<?= base_url('admin/news') ?>"
           class="<?= str_starts_with(uri_string(), 'admin/news') ? 'active' : '' ?>">
            <span class="adm-nav-icon">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor">
                    <path d="M2 2h12v1H2zm0 3h12v1H2zm0 3h8v1H2zm0 3h6v1H2z"/>
                </svg>
            </span>
            Semua Berita
        </a>

        <a href="<?= base_url('admin/hero/edit') ?>"
           class="<?= str_starts_with(uri_string(), 'admin/hero') ? 'active' : '' ?>">
            <span class="adm-nav-icon">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor">
                    <path d="M0 2h16v8H0zm1 1v6h14V3z"/>
                    <path d="M3 11h10v1H3zm2 2h6v1H5z"/>
                </svg>
            </span>
            Hero Section
        </a>

        <a href="<?= base_url('admin/about/edit') ?>"
           class="<?= str_starts_with(uri_string(), 'admin/about') ? 'active' : '' ?>">
            <span class="adm-nav-icon">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor">
                    <path d="M8 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1zm0 1a6 6 0 1 1 0 12A6 6 0 0 1 8 2zm-.5 4.5h1v5h-1zm0-2h1v1h-1z"/>
                </svg>
            </span>
            About Section
        </a>

        <a href="<?= base_url('admin/contact') ?>"
           class="<?= str_starts_with(uri_string(), 'admin/contact') ? 'active' : '' ?>">
            <span class="adm-nav-icon">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor">
                    <path d="M0 2h16v10H0zm1 1v8h14V3zm2 2h10v1H3zm0 3h7v1H3z"/>
                </svg>
            </span>
            Pesan Masuk
        </a>

        <div class="adm-nav-divider"></div>
        <div class="adm-nav-label">Akun</div>

    </nav>

    <div class="adm-sidebar-footer">
        <div class="adm-user">
            <div class="adm-avatar">
                <?= strtoupper(substr(session('username') ?? 'A', 0, 1)) ?>
            </div>
            <div class="adm-user-info">
                <p><?= session('username') ?? 'Admin' ?></p>
                <span>Administrator</span>
            </div>
            <a href="<?= base_url('/logout') ?>" class="adm-logout" title="Logout">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor">
                    <path d="M10 3h3v10h-3v1h4V2h-4zm-1 9l4-4-4-4v3H2v2h7z"/>
                </svg>
            </a>
        </div>
    </div>

</aside>