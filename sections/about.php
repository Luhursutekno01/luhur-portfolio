<?php

/*
|--------------------------------------------------------------------------
| ABOUT SECTION - DATABASE VERSION
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| BASIC SETTINGS
|--------------------------------------------------------------------------
*/

$aboutTitle = $setting['site_name'] ?? 'Luhur Sutekno';

$aboutDescription = $setting['description']
    ?? 'Saya adalah seorang Web Developer dan mahasiswa Sistem Informasi yang memiliki ketertarikan pada pengembangan website, sistem informasi, data, dan teknologi digital.';


/*
|--------------------------------------------------------------------------
| PROFILE IMAGE
|--------------------------------------------------------------------------
|
| Cari field gambar profile dari data settings.
|
*/

$profileImage = '';

$profileFields = [
    'profile_image',
    'profile',
    'profile_photo',
    'photo',
    'foto',
    'image',
    'foto_profil',
    'profile_picture'
];

foreach ($profileFields as $field) {

    if (
        isset($setting[$field]) &&
        !empty($setting[$field])
    ) {
        $profileImage = $setting[$field];
        break;
    }
}


/*
|--------------------------------------------------------------------------
| BUILD PROFILE IMAGE URL
|--------------------------------------------------------------------------
*/

$profileImageUrl = '';

if (!empty($profileImage)) {

    /*
    | URL penuh
    */

    if (
        str_starts_with($profileImage, 'http://') ||
        str_starts_with($profileImage, 'https://')
    ) {

        $profileImageUrl = $profileImage;

    }

    /*
    | Sudah berupa path uploads
    */

    elseif (
        str_starts_with($profileImage, 'uploads/')
    ) {

        $profileImageUrl =
            BASE_URL . $profileImage;

    }

    /*
    | Hanya nama file
    */

    else {

        $profileImageUrl =
            BASE_URL .
            'uploads/settings/profile/' .
            $profileImage;
    }
}


/*
|--------------------------------------------------------------------------
| PROJECT COUNT
|--------------------------------------------------------------------------
*/

$projectCount = 0;

try {

    $stmt = $pdo->query(
        "SELECT COUNT(*) FROM projects"
    );

    $projectCount = (int) $stmt->fetchColumn();

} catch (PDOException $e) {

    $projectCount = 0;
}


/*
|--------------------------------------------------------------------------
| TECHNOLOGY COUNT
|--------------------------------------------------------------------------
*/

$technologyCount = 0;

try {

    $stmt = $pdo->query(
        "SELECT COUNT(*) FROM skills"
    );

    $technologyCount = (int) $stmt->fetchColumn();

} catch (PDOException $e) {

    $technologyCount = 0;
}


/*
|--------------------------------------------------------------------------
| LANGUAGE COUNT
|--------------------------------------------------------------------------
*/

$languageCount = 0;

try {

    $stmt = $pdo->query(
        "SELECT COUNT(*) FROM languages"
    );

    $languageCount = (int) $stmt->fetchColumn();

} catch (PDOException $e) {

    $languageCount = 0;
}


// Statistik About dari database
$projectCount = 0;
$skillCount = 0;
$languageCount = 0;
$educationCount = 0;

try {

    $projectCount = (int) $pdo
        ->query("SELECT COUNT(*) FROM projects")
        ->fetchColumn();

    $skillCount = (int) $pdo
        ->query("SELECT COUNT(*) FROM skills")
        ->fetchColumn();

    $languageCount = (int) $pdo
        ->query("SELECT COUNT(*) FROM languages")
        ->fetchColumn();

    $educationCount = (int) $pdo
        ->query("SELECT COUNT(*) FROM education")
        ->fetchColumn();

} catch (PDOException $e) {

    // Jangan membuat frontend error jika tabel belum tersedia
    $projectCount = 0;
    $skillCount = 0;
    $languageCount = 0;
    $educationCount = 0;

}

?>


<section
    id="about"
    class="relative overflow-hidden py-20 sm:py-24"
>


    <!-- =====================================================
         BACKGROUND
    ====================================================== -->

    <div
        class="pointer-events-none absolute -left-40 top-40 h-96 w-96 rounded-full bg-blue-400/20 blur-3xl"
    ></div>

    <div
        class="pointer-events-none absolute -right-40 bottom-20 h-96 w-96 rounded-full bg-cyan-400/20 blur-3xl"
    ></div>


    <!-- =====================================================
         CONTAINER
    ====================================================== -->

    <div
        class="relative z-10 mx-auto w-full max-w-6xl px-5 sm:px-8 lg:px-10"
    >


        <!-- =================================================
             HEADING
        ================================================== -->

        <div
            class="mx-auto mb-12 max-w-2xl text-center"
        >

            <span
                class="mb-3 inline-block text-xs font-bold uppercase tracking-[0.22em] text-blue-600 dark:text-blue-400"
            >
                TENTANG SAYA
            </span>


            <h2
                class="text-4xl font-extrabold tracking-tight  sm:text-5xl dark:text-white"
            >
                Mengenal

                <span
                    class="bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"
                >
                    Saya
                </span>

            </h2>


            <p
                class="mx-auto mt-4 max-w-xl text-sm leading-7 sm:text-base text-slate-600"
            >
                Sedikit cerita tentang perjalanan, minat,
                dan fokus saya di dunia teknologi.
            </p>

        </div>


        <!-- =================================================
             MAIN CONTENT
        ================================================== -->

        <div
            class="grid items-stretch gap-6 lg:grid-cols-[1.6fr_1fr]"
        >


            <!-- =================================================
                 ABOUT CARD
            ================================================== -->

            <div
                class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white/80 p-7 shadow-[0_20px_60px_rgba(30,100,180,0.08)] backdrop-blur-xl sm:p-8 dark:border-white/10 dark:bg-white/[0.05]"
            >

                <!-- DECORATION -->

                <div
                    class="pointer-events-none absolute -right-20 -top-20 h-56 w-56 rounded-full bg-blue-100/70 dark:bg-blue-500/10"
                ></div>


                <!-- HEADER -->

                <div
                    class="relative mb-6 flex items-center gap-4"
                >


                    <!-- PROFILE -->

                    <div
                        class="h-16 w-16 shrink-0 overflow-hidden rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 p-[2px] shadow-lg shadow-blue-500/20"
                    >

                        <?php if (!empty($profileImageUrl)): ?>

                            <img
                                src="<?= htmlspecialchars($profileImageUrl) ?>"
                                alt="<?= htmlspecialchars($aboutTitle) ?>"
                                class="h-full w-full rounded-[14px] object-cover"
                                loading="lazy"
                            >

                        <?php else: ?>

                            <div
                                class="flex h-full w-full items-center justify-center rounded-[14px] bg-gradient-to-br from-blue-600 to-cyan-500 text-2xl font-black text-white"
                            >
                                <?= htmlspecialchars(
                                    strtoupper(
                                        mb_substr(
                                            $aboutTitle,
                                            0,
                                            1
                                        )
                                    )
                                ) ?>
                            </div>

                        <?php endif; ?>

                    </div>


                    <!-- NAME -->

                    <div>

                        <span
                            class="text-xs font-bold uppercase tracking-[0.18em] text-slate-600"
                        >
                            TENTANG SAYA
                        </span>

                        <h3
                            class="mt-1 text-xl font-bold text-slate-900 dark:text-white"
                        >
                            <?= htmlspecialchars($aboutTitle) ?>
                        </h3>

                    </div>

                </div>


                <!-- DESCRIPTION -->

                <div
                    class="relative space-y-4 text-sm leading-7 text-slate-800 sm:text-base dark:text-slate-500"
                >

                    <p>
                        <?= nl2br(
                            htmlspecialchars($aboutDescription)
                        ) ?>
                    </p>


                    <p>
                        Saya berfokus pada pembuatan solusi digital
                        yang modern, responsif, mudah digunakan,
                        serta memiliki struktur sistem yang baik.
                    </p>

                </div>


                <!-- =================================================
                     TAGS
                ================================================== -->

                <div
                    class="relative mt-7 flex flex-wrap gap-2"
                >

                    <span
                        class="inline-flex items-center gap-2 rounded-xl border border-blue-100 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 dark:border-blue-400/10 dark:bg-blue-400/10 dark:text-blue-300"
                    >
                        <i class="fa-solid fa-code"></i>
                        Web Development
                    </span>


                    <span
                        class="inline-flex items-center gap-2 rounded-xl border border-cyan-100 bg-cyan-50 px-3 py-2 text-xs font-semibold text-cyan-700 dark:border-cyan-400/10 dark:bg-cyan-400/10 dark:text-cyan-300"
                    >
                        <i class="fa-solid fa-database"></i>
                        Database
                    </span>


                    <span
                        class="inline-flex items-center gap-2 rounded-xl border border-emerald-100 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 dark:border-emerald-400/10 dark:bg-emerald-400/10 dark:text-emerald-300"
                    >
                        <i class="fa-solid fa-chart-line"></i>
                        Data
                    </span>


                    <span
                        class="inline-flex items-center gap-2 rounded-xl border border-violet-100 bg-violet-50 px-3 py-2 text-xs font-semibold text-violet-700 dark:border-violet-400/10 dark:bg-violet-400/10 dark:text-violet-300"
                    >
                        <i class="fa-solid fa-laptop-code"></i>
                        Sistem Informasi
                    </span>

                </div>

            </div>


            <!-- =================================================
                 STATISTICS
            ================================================== -->

            <div
                class="grid grid-cols-2 gap-4"
            >


                <!-- PROJECTS -->

                <div
                    class="flex min-h-[145px] flex-col justify-center rounded-3xl border border-slate-200 bg-white/80 p-6 shadow-[0_15px_45px_rgba(30,100,180,0.06)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/[0.05]"
                >

                    <div
                        class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-400/10 dark:text-blue-400"
                    >
                        <i class="fa-solid fa-layer-group"></i>
                    </div>


                    <strong
                        class="text-3xl font-extrabold text-slate-900 dark:text-white"
                    >
                        <?= $projectCount ?>+
                    </strong>


                    <span
                        class="mt-1 text-xs font-semibold text-slate-600"
                    >
                        Projects
                    </span>

                </div>


                <!-- SKILLS -->

                <div
                    class="flex min-h-[145px] flex-col justify-center rounded-3xl border border-slate-200 bg-white/80 p-6 shadow-[0_15px_45px_rgba(30,100,180,0.06)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/[0.05]"
                >

                    <div
                        class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-400/10 dark:text-cyan-400"
                    >
                        <i class="fa-solid fa-code"></i>
                    </div>

                    <strong
                        class="text-3xl font-extrabold text-slate-900 dark:text-white"
                    >
                        <?= $technologyCount ?>+
                    </strong>

                    <span
                        class="mt-1 text-xs font-semibold text-slate-600"
                    >
                        Skills
                    </span>

                </div>


                <!-- TECHNOLOGIES -->

                <div
                    class="flex min-h-[145px] flex-col justify-center rounded-3xl border border-slate-200 bg-white/80 p-6 shadow-[0_15px_45px_rgba(30,100,180,0.06)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/[0.05]"
                >

                    <div
                        class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-400/10 dark:text-emerald-400"
                    >
                        <i class="fa-solid fa-code"></i>
                    </div>


                    <strong
                        class="text-3xl font-extrabold text-slate-900 dark:text-white"
                    >
                        <?= $technologyCount ?>+
                    </strong>


                    <span
                        class="mt-1 text-xs font-semibold text-slate-600"
                    >
                        Technologies
                    </span>

                </div>


                <!-- LANGUAGES -->

                <div
                    class="flex min-h-[145px] flex-col justify-center rounded-3xl border border-slate-200 bg-white/80 p-6 shadow-[0_15px_45px_rgba(30,100,180,0.06)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/[0.05]"
                >

                    <div
                        class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-600 dark:bg-violet-400/10 dark:text-violet-400"
                    >
                        <i class="fa-solid fa-language"></i>
                    </div>


                    <strong
                        class="text-3xl font-extrabold text-slate-900 dark:text-white"
                    >
                        <?= $languageCount ?>+
                    </strong>


                    <span
                        class="mt-1 text-xs font-semibold text-slate-600"
                    >
                        Bahasa
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>