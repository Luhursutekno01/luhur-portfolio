<?php

/*
|--------------------------------------------------------------------------
| HERO
|--------------------------------------------------------------------------
*/

$siteName =
    $setting['site_name']
    ?? 'Luhur Sutekno';

$heroDescription =
    $setting['description']
    ?? 'Saya membangun solusi digital, sistem informasi, dan website yang modern, efektif, dan mudah digunakan.';


/*
|--------------------------------------------------------------------------
| FIND PROFILE IMAGE
|--------------------------------------------------------------------------
| Lokasi:
| uploads/settings/profile/
|--------------------------------------------------------------------------
*/

$profileFiles = glob(
    __DIR__ . '/../uploads/settings/profile/*.{png,jpg,jpeg,webp,gif}',
    GLOB_BRACE
);

$profileUrl = '';

if ($profileFiles !== false && !empty($profileFiles)) {

    $profileFilename = basename($profileFiles[0]);

    $profileUrl =
        BASE_URL .
        'uploads/settings/profile/' .
        rawurlencode($profileFilename);
}

?>

<section
    id="home"
    class="hero-section relative min-h-[calc(100vh-64px)] overflow-hidden"
>

    <!-- BACKGROUND -->
    <div
        class="hero-background"
        aria-hidden="true"
    >
        <div class="hero-glow hero-glow-blue"></div>
        <div class="hero-glow hero-glow-cyan"></div>
        <div class="hero-grid"></div>
    </div>


    <!-- CONTAINER -->
    <div class="w-full max-w-7xl mx-auto px-5 sm:px-7 lg:px-10">

        <div
            class="
                hero-grid-layout
                grid
                grid-cols-1
                lg:grid-cols-[1.05fr_0.95fr]
                items-center
                gap-8
                lg:gap-10
                xl:gap-12
                lg:h-[calc(100vh-64px)]
                lg:min-h-0
                py-8
                lg:py-0
                lg:-translate-y-8
            "
        >


            <!-- =================================================
                 LEFT CONTENT
            ================================================== -->

            <div class="hero-content min-w-0">

                <!-- STATUS -->

                <div class="hero-status">

                    <span class="hero-status-dot"></span>

                    <span>
                        Open for Work &amp; Collaborations 🚀
                    </span>

                </div>


                <!-- GREETING -->

                <p
                    class="hero-greeting"
                    data-i18n="hero.greeting"
                >
                    Halo, Saya
                </p>


                <!-- NAME -->

                <h1 class="hero-title">

                    <?= htmlspecialchars($siteName) ?>

                </h1>


                <!-- ROLE -->

                <div class="hero-role">

                    <span>
                        Web Developer
                    </span>

                    <span class="hero-role-dot">
                        •
                    </span>

                    <span class="hero-role-highlight">
                        Information Systems
                    </span>

                </div>


                <!-- DESCRIPTION -->

                <p
                    class="hero-description"
                    data-i18n="hero.description"
                >
                    <?= htmlspecialchars($heroDescription) ?>
                </p>


                <!-- BUTTON -->

                <div class="hero-actions">

                    <a
                        href="#projects"
                        class="hero-btn hero-btn-primary"
                    >

                        <i class="fa-solid fa-briefcase"></i>

                        <span>
                            Lihat Portfolio
                        </span>

                    </a>


                    <a
                        href="#contact"
                        class="hero-btn hero-btn-secondary"
                    >

                        <i class="fa-solid fa-paper-plane"></i>

                        <span>
                            Hubungi Saya
                        </span>

                    </a>

                </div>


                <!-- SOCIAL -->

                <div class="hero-social">

                    <span class="hero-social-label">
                        CONNECT:
                    </span>


                    <a
                        href="https://github.com/Luhursutekno01"
                        class="hero-social-link"
                        aria-label="GitHub"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <i class="fa-brands fa-github"></i>
                    </a>


                    <a
                        href="https://www.linkedin.com/in/luhur-sutekno/"
                        class="hero-social-link"
                        aria-label="LinkedIn"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>


                    <a
                        href="https://instagram.com/luhursutekno"
                        class="hero-social-link"
                        aria-label="Instagram"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <i class="fa-brands fa-instagram"></i>
                    </a>


                    <a
                        href="https://wa.me/62895360400421"
                        class="hero-social-link"
                        aria-label="WhatsApp"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>

                </div>

            </div>


            <!-- =================================================
                 PROFILE
            ================================================== -->

            <div
                class="
                    hero-profile-wrapper
                    w-full
                    max-w-[560px]
                    mx-auto
                    lg:ml-auto
                    lg:mr-0
                "
            >

                <div
                    class="hero-profile-glow"
                    aria-hidden="true"
                ></div>


                <div class="hero-profile">

                    <?php if (!empty($profileUrl)): ?>

                        <img
                            src="<?= htmlspecialchars($profileUrl) ?>"
                            alt="<?= htmlspecialchars($siteName) ?>"
                            class="hero-profile-image"
                            loading="eager"
                        >

                    <?php else: ?>

                        <div class="hero-profile-fallback">

                            <?= strtoupper(
                                mb_substr(
                                    $siteName,
                                    0,
                                    1
                                )
                            ) ?>

                        </div>

                    <?php endif; ?>

                </div>


                <!-- TOP CARD -->

                <div
                    class="
                        absolute
                        -top-3
                        right-0
                        z-20

                        flex
                        items-center
                        gap-2

                        rounded-2xl
                        border
                        border-slate-700/50
                        bg-slate-900/95

                        px-3
                        py-2

                        shadow-xl
                        backdrop-blur-md

                        scale-90
                        origin-top-right

                        sm:top-[4%]
                        sm:right-[-2%]
                        sm:scale-100

                        lg:top-[6%]
                        lg:right-[-6%]
                    "
                >

                    <div
                        class="
                            flex
                            h-9
                            w-9
                            shrink-0
                            items-center
                            justify-center

                            rounded-xl
                            bg-blue-600/15
                            text-blue-500

                            sm:h-11
                            sm:w-11
                        "
                    >
                        <i class="fa-solid fa-graduation-cap text-sm sm:text-lg"></i>
                    </div>

                    <div class="flex flex-col">

                        <span class="text-[8px] font-medium text-slate-400 sm:text-[10px]">
                            Status
                        </span>

                        <strong class="mt-0.5 whitespace-nowrap text-[10px] font-bold text-white sm:text-xs">
                            Mhs Sistem Informasi
                        </strong>

                    </div>

                </div>


                <!-- BOTTOM CARD -->

                <div
                    class="
                        absolute
                        bottom-[3%]
                        left-[-2%]
                        z-20

                        flex
                        items-center
                        gap-2

                        rounded-2xl
                        border
                        border-slate-700/50
                        bg-slate-900/95

                        px-3
                        py-2

                        shadow-xl
                        backdrop-blur-md

                        scale-90
                        origin-bottom-left

                        sm:bottom-[8%]
                        sm:left-[-3%]
                        sm:scale-100

                        lg:bottom-[15%]
                        lg:left-[-1%]
                    "
                >

                    <div
                        class="
                            flex
                            h-9
                            w-9
                            shrink-0
                            items-center
                            justify-center

                            rounded-xl
                            bg-blue-600/15
                            text-blue-500

                            sm:h-11
                            sm:w-11
                        "
                    >
                        <i class="fa-solid fa-code text-sm sm:text-lg"></i>
                    </div>

                    <div class="flex flex-col">

                        <span class="text-[8px] font-medium text-slate-400 sm:text-[10px]">
                            Spesialisasi
                        </span>

                        <strong class="mt-0.5 whitespace-nowrap text-[10px] font-bold text-white sm:text-xs">
                            Web &amp; Data
                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>