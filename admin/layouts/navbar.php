<nav class="admin-navbar" aria-label="Navbar admin">

    <div class="admin-navbar-left">
        <button id="sidebarToggle" type="button" class="admin-icon-btn admin-menu-toggle" aria-label="Buka menu navigasi" aria-controls="sidebar" aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="admin-navbar-title">
            <span>Dashboard</span>
        </div>
    </div>

    <div class="admin-navbar-right">

        <button type="button" class="admin-icon-btn admin-search-btn" aria-label="Cari">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>

        <button id="themeToggle" type="button" class="admin-icon-btn" aria-label="Aktifkan mode gelap" aria-pressed="false">
            <i class="fa-solid fa-moon"></i>
        </button>

        <button type="button" class="admin-icon-btn admin-notification" aria-label="Notifikasi">
            <i class="fa-solid fa-bell"></i>
            <span>0</span>
        </button>

        <div class="admin-profile">
            <img src="<?= BASE_URL ?>assets/img/profile.png" alt="Profile administrator">
            <div class="admin-profile-text">
                <strong><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Administrator', ENT_QUOTES, 'UTF-8'); ?></strong>
                <small>Administrator</small>
            </div>
        </div>

    </div>
</nav>
