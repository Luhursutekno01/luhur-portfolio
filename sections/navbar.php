<?php

/*
|--------------------------------------------------------------------------
| NAVBAR
|--------------------------------------------------------------------------
| File:
| sections/navbar.php
|
| Logo:
| uploads/settings/logo/
|
| Favicon:
| uploads/settings/favicon/
|
| Profile:
| uploads/settings/profile/
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| SITE NAME
|--------------------------------------------------------------------------
*/

$siteName = $setting['site_name'] ?? 'Luhur Sutekno';


/*
|--------------------------------------------------------------------------
| FIND LOGO FILE
|--------------------------------------------------------------------------
| Jangan bergantung pada nama file di database.
| Kita cari langsung file yang benar-benar ada.
|--------------------------------------------------------------------------
*/

$logoFiles = glob(
    __DIR__ . '/../uploads/settings/logo/*.{png,jpg,jpeg,webp,gif,svg}',
    GLOB_BRACE
);

$logoUrl = '';

if ($logoFiles !== false && !empty($logoFiles)) {

    /*
     * Ambil file pertama yang ditemukan
     */
    $logoFilename = basename($logoFiles[0]);

    $logoUrl =
        BASE_URL .
        'uploads/settings/logo/' .
        rawurlencode($logoFilename);
}


/*
|--------------------------------------------------------------------------
| MOBILE / DESKTOP
|--------------------------------------------------------------------------
*/

?>

<header
    id="mainNavbar"
    class="fixed top-0 left-0 right-0 z-50"
>

    <div class="navbar-container">


        <!-- =====================================================
             LOGO
        ====================================================== -->

        <a
            href="<?= BASE_URL ?>"
            class="navbar-brand"
            aria-label="<?= htmlspecialchars($siteName) ?>"
        >

            <?php if (!empty($logoUrl)): ?>

                <img
                    src="<?= htmlspecialchars($logoUrl) ?>"
                    alt="<?= htmlspecialchars($siteName) ?>"
                    class="navbar-logo"
                >

            <?php else: ?>

                <!-- FALLBACK JIKA LOGO TIDAK DITEMUKAN -->

                <div class="navbar-logo navbar-logo-fallback">
                    <?= htmlspecialchars(
                        strtoupper(
                            mb_substr(
                                $siteName,
                                0,
                                1
                            )
                        )
                    ) ?>
                </div>

            <?php endif; ?>


            <div class="navbar-brand-text">

                <span class="navbar-brand-name">
                    <?= htmlspecialchars($siteName) ?>
                </span>

                <span class="navbar-brand-subtitle">
                    Portfolio
                </span>

            </div>

        </a>


        <!-- =====================================================
             DESKTOP NAVIGATION
        ====================================================== -->

        <nav
            class="navbar-nav"
            aria-label="Main navigation"
        >

            <a
                href="#home"
                data-nav="home"
                data-i18n="nav.home"
                class="nav-link"
            >
                Home
            </a>


            <a
                href="#about"
                data-nav="about"
                data-i18n="nav.about"
                class="nav-link"
            >
                Tentang
            </a>


            <a
                href="#skills"
                data-nav="skills"
                data-i18n="nav.skills"
                class="nav-link"
            >
                Keterampilan
            </a>


            <a
                href="#education"
                data-nav="education"
                data-i18n="nav.education"
                class="nav-link"
            >
                Pendidikan
            </a>

            <a
                href="#certificates"
                data-nav="certificates"
                data-i18n="nav.certificates"
                class="nav-link"
            >
                Sertifikat
            </a>


            <a
                href="#experience"
                data-nav="experience"
                data-i18n="nav.experience"
                class="nav-link"
            >
                Pengalaman
            </a>


            <a
                href="#projects"
                data-nav="projects"
                data-i18n="nav.projects"
                class="nav-link"
            >
                Proyek
            </a>


            <a
                href="#articles"
                data-nav="articles"
                data-i18n="nav.articles"
                class="nav-link"
            >
                Artikel
            </a>


            <a
                href="#contact"
                data-nav="contact"
                data-i18n="nav.contact"
                class="nav-link"
            >
                Kontak
            </a>

        </nav>


        <!-- =====================================================
             RIGHT ACTIONS
        ====================================================== -->

        <div class="navbar-actions">


            <!-- =================================================
                 LANGUAGE
            ================================================== -->

            <!-- LANGUAGE -->

            <div class="language-wrapper">

                <button
                    type="button"
                    id="languageToggle"
                    class="language-toggle"
                    aria-label="Pilih bahasa"
                    aria-expanded="false"
                >

                    <span id="currentLanguageFlag">
                        🇮🇩
                    </span>

                    <span id="currentLanguageCode">
                        ID
                    </span>

                    <i
                        id="languageChevron"
                        class="fa-solid fa-chevron-down"
                    ></i>

                </button>


                <div
                    id="languageDropdown"
                    class="language-dropdown"
                >

                    <button
                        type="button"
                        class="language-option"
                        data-google-lang="id"
                    >
                        🇮🇩
                        <span>Indonesia</span>
                    </button>


                    <button
                        type="button"
                        class="language-option"
                        data-google-lang="en"
                    >
                        🇬🇧
                        <span>English</span>
                    </button>


                    <button
                        type="button"
                        class="language-option"
                        data-google-lang="de"
                    >
                        🇩🇪
                        <span>Deutsch</span>
                    </button>

                </div>

            </div>          


            <!-- =================================================
                 DARK MODE
            ================================================== -->

            <button
                type="button"
                id="themeToggle"
                class="navbar-icon-button"
                aria-label="Toggle dark mode"
                title="Toggle dark mode"
            >

                <i
                    id="themeIcon"
                    class="fa-solid fa-moon"
                    aria-hidden="true"
                ></i>

            </button>


            <!-- =================================================
                 MOBILE MENU
            ================================================== -->

            <button
                type="button"
                id="mobileMenuButton"
                class="navbar-icon-button mobile-menu-button"
                aria-label="Open menu"
                aria-expanded="false"
                aria-controls="mobileMenu"
            >

                <i
                    id="mobileMenuIcon"
                    class="fa-solid fa-bars"
                    aria-hidden="true"
                ></i>

            </button>

        </div>

    </div>


    <!-- =========================================================
         MOBILE NAVIGATION
    ========================================================== -->

    <div
        id="mobileMenu"
        class="mobile-menu"
    >

        <nav aria-label="Mobile navigation">

            <a
                href="#home"
                data-nav="home"
                data-i18n="nav.home"
                class="mobile-nav-link"
            >

                <i class="fa-solid fa-house"></i>

                <span>
                    Home
                </span>

            </a>


            <a
                href="#about"
                data-nav="about"
                data-i18n="nav.about"
                class="mobile-nav-link"
            >

                <i class="fa-solid fa-user"></i>

                <span>
                    Tentang
                </span>

            </a>


            <a
                href="#skills"
                data-nav="skills"
                data-i18n="nav.skills"
                class="mobile-nav-link"
            >

                <i class="fa-solid fa-code"></i>

                <span>
                    Keterampilan
                </span>

            </a>


            <a
                href="#education"
                data-nav="education"
                data-i18n="nav.education"
                class="mobile-nav-link"
            >

                <i class="fa-solid fa-graduation-cap"></i>

                <span>
                    Pendidikan
                </span>

            </a>


            <a
                href="#experience"
                data-nav="experience"
                data-i18n="nav.experience"
                class="mobile-nav-link"
            >

                <i class="fa-solid fa-briefcase"></i>

                <span>
                    Pengalaman
                </span>

            </a>


            <a
                href="#projects"
                data-nav="projects"
                data-i18n="nav.projects"
                class="mobile-nav-link"
            >

                <i class="fa-solid fa-layer-group"></i>

                <span>
                    Proyek
                </span>

            </a>


            <a
                href="#articles"
                data-nav="articles"
                data-i18n="nav.articles"
                class="mobile-nav-link"
            >

                <i class="fa-solid fa-newspaper"></i>

                <span>
                    Artikel
                </span>

            </a>


            <a
                href="#contact"
                data-nav="contact"
                data-i18n="nav.contact"
                class="mobile-nav-link"
            >

                <i class="fa-solid fa-envelope"></i>

                <span>
                    Kontak
                </span>

            </a>

        </nav>


        <!-- =====================================================
             MOBILE LANGUAGE
        ====================================================== -->

        <div class="mobile-language">

            <button
                type="button"
                class="mobile-language-option"
                data-google-lang="id"
            >
                🇮🇩
                <span>ID</span>
            </button>


            <button
                type="button"
                class="mobile-language-option"
                data-google-lang="en"
            >
                🇬🇧
                <span>EN</span>
            </button>


            <button
                type="button"
                class="mobile-language-option"
                data-google-lang="de"
            >
                🇩🇪
                <span>DE</span>
            </button>

        </div>

    </div>

</header>