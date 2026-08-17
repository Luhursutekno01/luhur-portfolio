<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
$currentPath = rtrim($currentPath, '/') . '/';

function adminMenuActive(string $needle, string $currentPath): string
{
    return strpos($currentPath, $needle) !== false ? 'menu-active' : '';
}
?>

<aside id="sidebar" class="admin-sidebar" aria-label="Navigasi admin">

    <div class="admin-sidebar-brand">
        <a
            href="<?= BASE_URL ?>admin/dashboard.php"
            class="admin-brand"
            aria-label="Luhur Admin"
        >
            <span>Luhur</span><strong>Admin</strong>
        </a>
    </div>


    <nav class="admin-sidebar-nav">

        <!-- Dashboard -->
        <a
            href="<?= BASE_URL ?>admin/dashboard.php"
            class="admin-menu <?= adminMenuActive('/admin/dashboard.php', $currentPath) ?>"
        >
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>


        <!-- Projects -->
        <a
            href="<?= BASE_URL ?>admin/projects/"
            class="admin-menu <?= adminMenuActive('/admin/projects/', $currentPath) ?>"
        >
            <i class="fa-solid fa-layer-group"></i>
            <span>Projects</span>
        </a>


        <!-- Articles -->
        <a
            href="<?= BASE_URL ?>admin/articles/"
            class="admin-menu <?= adminMenuActive('/admin/articles/', $currentPath) ?>"
        >
            <i class="fa-solid fa-newspaper"></i>
            <span>Articles</span>
        </a>


        <!-- Skills -->
        <a
            href="<?= BASE_URL ?>admin/skills/"
            class="admin-menu <?= adminMenuActive('/admin/skills/', $currentPath) ?>"
        >
            <i class="fa-solid fa-code"></i>
            <span>Skills</span>
        </a>


        <!-- Education -->
        <a
            href="<?= BASE_URL ?>admin/education/"
            class="admin-menu <?= adminMenuActive('/admin/education/', $currentPath) ?>"
        >
            <i class="fa-solid fa-graduation-cap"></i>
            <span>Education</span>
        </a>

        <!-- Certificates -->
        <a
            href="<?= BASE_URL ?>admin/certificates/"
            class="admin-menu <?= adminMenuActive('/admin/certificates/', $currentPath) ?>"
        >
            <i class="fa-solid fa-certificate"></i>
            <span>Certificates</span>
        </a>


        <!-- Experience -->
        <a
            href="<?= BASE_URL ?>admin/experience/"
            class="admin-menu <?= adminMenuActive('/admin/experience/', $currentPath) ?>"
        >
            <i class="fa-solid fa-briefcase"></i>
            <span>Experience</span>
        </a>


        <!-- Gallery -->
        <a
            href="<?= BASE_URL ?>admin/gallery/"
            class="admin-menu <?= adminMenuActive('/admin/gallery/', $currentPath) ?>"
        >
            <i class="fa-solid fa-images"></i>
            <span>Gallery</span>
        </a>


        <!-- Languages -->
        <a
            href="<?= BASE_URL ?>admin/languages/"
            class="admin-menu <?= adminMenuActive('/admin/languages/', $currentPath) ?>"
        >
            <i class="fa-solid fa-language"></i>
            <span>Languages</span>
        </a>


        <!-- Messages -->
        <a
            href="<?= BASE_URL ?>admin/messages/"
            class="admin-menu <?= adminMenuActive('/admin/messages/', $currentPath) ?>"
        >
            <i class="fa-solid fa-envelope"></i>
            <span>Messages</span>
        </a>


        <!-- Settings -->
        <a
            href="<?= BASE_URL ?>admin/settings/"
            class="admin-menu <?= adminMenuActive('/admin/settings/', $currentPath) ?>"
        >
            <i class="fa-solid fa-gear"></i>
            <span>Settings</span>
        </a>

    </nav>


    <div class="admin-sidebar-footer">

        <a
            id="logoutBtn"
            href="<?= BASE_URL ?>admin/logout.php"
            class="admin-menu admin-logout"
        >
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </a>

    </div>
</aside>

<div id="overlay" class="admin-overlay" aria-hidden="true"></div>
