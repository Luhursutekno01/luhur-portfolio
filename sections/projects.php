<?php

/*
|--------------------------------------------------------------------------
| PROJECTS SECTION
|--------------------------------------------------------------------------
| Database table : projects
|
| id
| category_id
| judul
| slug
| thumbnail
| gallery
| deskripsi_singkat
| deskripsi
| teknologi
| github
| demo
| status
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| GET PROJECTS
|--------------------------------------------------------------------------
*/

$projects = [];

try {

    $stmt = $pdo->prepare("
        SELECT
            id,
            category_id,
            judul,
            slug,
            thumbnail,
            gallery,
            deskripsi_singkat,
            deskripsi,
            teknologi,
            demo,
            status
        FROM projects
        WHERE status = 'publish'
        ORDER BY created_at DESC
    ");

    $stmt->execute();

    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $projects = [];

}


/*
|--------------------------------------------------------------------------
| IMAGE URL
|--------------------------------------------------------------------------
|
| Database thumbnail biasanya cukup berisi:
|
| 17858953596_6a71f69c3b546.png
|
| File sebenarnya:
|
| uploads/projects/thumbnail/17858953596_6a71f69c3b546.png
|
|--------------------------------------------------------------------------
*/

function getProjectThumbnail($thumbnail)
{
    if (empty($thumbnail)) {
        return '';
    }

    $thumbnail = trim($thumbnail);

    /*
    | Kalau sudah URL lengkap
    */

    if (
        filter_var(
            $thumbnail,
            FILTER_VALIDATE_URL
        )
    ) {
        return $thumbnail;
    }

    /*
    | Bersihkan slash
    */

    $thumbnail = ltrim($thumbnail, '/');


    /*
    | Kalau database sudah menyimpan:
    | uploads/projects/thumbnail/file.png
    */

    if (
        strpos(
            $thumbnail,
            'uploads/projects/thumbnail/'
        ) === 0
    ) {

        return '/' . $thumbnail;
    }


    /*
    | Kalau hanya nama file:
    | file.png
    */

    return '/uploads/projects/thumbnail/' . $thumbnail;
}


/*
|--------------------------------------------------------------------------
| TECHNOLOGY
|--------------------------------------------------------------------------
*/

function getProjectTechnologies($technology)
{
    if (empty($technology)) {
        return [];
    }

    /*
    | Mendukung:
    |
    | HTML,CSS,PHP
    | HTML | CSS | PHP
    | HTML, CSS, PHP
    */

    $items = preg_split(
        '/[,|]+/',
        $technology
    );

    $items = array_map(
        'trim',
        $items
    );

    $items = array_filter(
        $items
    );

    return array_values(
        $items
    );
}


/*
|--------------------------------------------------------------------------
| DESCRIPTION
|--------------------------------------------------------------------------
*/

function getProjectDescription($project)
{
    $description =
        $project['deskripsi_singkat']
        ?? $project['deskripsi']
        ?? '';

    $description = trim(
        strip_tags($description)
    );

    if (
        mb_strlen($description) > 145
    ) {

        $description =
            mb_substr(
                $description,
                0,
                145
            ) . '...';
    }

    return $description;
}

?>


<!-- =========================================================
     PROJECTS
========================================================= -->

<section
    id="projects"
    class="relative overflow-hidden py-20"
>


    <!-- =====================================================
         BACKGROUND GLOW
    ====================================================== -->

    <div
        class="pointer-events-none absolute -left-40 top-40 h-96 w-96 rounded-full bg-blue-400/10 blur-3xl"
        aria-hidden="true"
    ></div>

    <div
        class="pointer-events-none absolute -right-40 bottom-20 h-96 w-96 rounded-full bg-cyan-400/10 blur-3xl"
        aria-hidden="true"
    ></div>


    <!-- =====================================================
         CONTAINER
    ====================================================== -->

    <div
        class="relative mx-auto w-full max-w-6xl px-5 sm:px-6 lg:px-8"
    >


        <!-- =================================================
             HEADING
        ================================================== -->

        <div class="mx-auto mb-12 max-w-2xl text-center">

            <span
                class="mb-3 inline-block text-xs font-bold uppercase tracking-[0.22em] text-blue-600 dark:text-blue-400"
            >
                PORTFOLIO
            </span>

            <h2
                class="text-4xl font-extrabold tracking-tight  sm:text-5xl dark:text-white"
            >

                Proyek
                <span
                    class="bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"
                >
                    Unggulan
                </span>

            </h2>

            <p
                class="mx-auto mt-4 max-w-xl text-sm leading-7 sm:text-base text-slate-600"
            >
                Beberapa proyek dan solusi digital
                yang pernah saya kerjakan.
            </p>

        </div>


        <!-- =================================================
             FILTER
        ================================================== -->

        <div
            class="mt-9 flex flex-wrap items-center justify-center gap-2"
        >

            <button
                type="button"
                data-project-filter="all"
                class="project-filter-btn rounded-full border border-blue-600 bg-blue-600 px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:-translate-y-0.5"
            >
                Semua
            </button>

            <button
                type="button"
                data-project-filter="1"
                class="project-filter-btn rounded-full border border-slate-200 bg-white px-5 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-300 hover:text-blue-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
            >
                Web
            </button>

            <button
                type="button"
                data-project-filter="2"
                class="project-filter-btn rounded-full border border-slate-200 bg-white px-5 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-300 hover:text-blue-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
            >
                Sistem Informasi
            </button>

            <button
                type="button"
                data-project-filter="3"
                class="project-filter-btn rounded-full border border-slate-200 bg-white px-5 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-300 hover:text-blue-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
            >
                Data
            </button>

        </div>


        <!-- =================================================
             PROJECT GRID
        ================================================== -->

        <?php if (!empty($projects)): ?>

            <div
                id="projects-grid"
                class="mx-auto mt-10 grid max-w-6xl grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"
            >


                <?php foreach ($projects as $project): ?>

                    <?php

                    $thumbnail =
                        getProjectThumbnail(
                            $project['thumbnail'] ?? ''
                        );

                    $description =
                        getProjectDescription(
                            $project
                        );

                    $technologies =
                        getProjectTechnologies(
                            $project['teknologi'] ?? ''
                        );

                    $demo =
                        trim(
                            $project['demo'] ?? ''
                        );

                    $categoryId =
                        (string) (
                            $project['category_id']
                            ?? ''
                        );

                    ?>


                    <!-- =========================================
                         PROJECT CARD
                    ========================================== -->

                    <article
                        data-project-card
                        data-category="<?= htmlspecialchars($categoryId) ?>"
                        class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-slate-900"
                    >


                        <!-- =====================================
                             THUMBNAIL
                        ====================================== -->

                        <div
                            class="relative h-52 overflow-hidden bg-slate-100 dark:bg-slate-800"
                        >

                            <?php if (!empty($thumbnail)): ?>

                                <img
                                    src="<?= BASE_URL ?>uploads/projects/thumbnail/<?= htmlspecialchars($project['thumbnail']) ?>"
                                    alt="<?= htmlspecialchars($project['judul']) ?>"
                                    class="w-full h-full object-cover"
                                    loading="lazy"
                                    onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                                >

                                <!-- fallback kalau gambar gagal -->

                                <div class="hidden absolute inset-0 flex items-center justify-center bg-slate-100 text-slate-400">
                                    <div class="text-center">
                                        <i class="fa-regular fa-image text-4xl mb-2"></i>
                                        <p class="text-sm">Image unavailable</p>
                                    </div>
                                </div>

                            <?php else: ?>

                                <div
                                    class="flex h-full items-center justify-center text-slate-400"
                                >

                                    <div class="text-center">

                                        <i
                                            class="fa-regular fa-image text-3xl"
                                        ></i>

                                        <p class="mt-2 text-xs">
                                            No image
                                        </p>

                                    </div>

                                </div>

                            <?php endif; ?>


                            <!-- CATEGORY -->

                            <span
                                class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wide text-blue-600 shadow-sm backdrop-blur dark:bg-slate-900/90 dark:text-blue-400"
                            >

                                <?php

                                if ($categoryId === '1') {

                                    echo 'WEB';

                                } elseif ($categoryId === '2') {

                                    echo 'INFORMATION SYSTEM';

                                } elseif ($categoryId === '3') {

                                    echo 'DATA';

                                } else {

                                    echo 'PROJECT';

                                }

                                ?>

                            </span>

                        </div>


                        <!-- =====================================
                             CONTENT
                        ====================================== -->

                        <div class="p-5">


                            <!-- TITLE -->

                            <h3
                                class="line-clamp-2 text-base font-extrabold leading-6 text-slate-900 dark:text-white"
                            >

                                <?= htmlspecialchars(
                                    $project['judul']
                                ) ?>

                            </h3>


                            <!-- DESCRIPTION -->

                            <?php if (!empty($description)): ?>

                                <p
                                    class="mt-3 line-clamp-3 text-xs leading-6 text-slate-600"
                                >

                                    <?= htmlspecialchars(
                                        $description
                                    ) ?>

                                </p>

                            <?php endif; ?>


                            <!-- TECHNOLOGIES -->

                            <?php if (!empty($technologies)): ?>

                                <div
                                    class="mt-4 flex flex-wrap gap-1.5"
                                >

                                    <?php foreach (
                                        array_slice(
                                            $technologies,
                                            0,
                                            4
                                        )
                                        as $technology
                                    ): ?>

                                        <span
                                            class="rounded-md bg-slate-100 px-2 py-1 text-[9px] font-bold text-slate-600 dark:bg-white/10 dark:text-slate-300"
                                        >

                                            <?= htmlspecialchars(
                                                $technology
                                            ) ?>

                                        </span>

                                    <?php endforeach; ?>

                                </div>

                            <?php endif; ?>


                            <!-- =================================
                                 BUTTON
                            ================================== -->

                            <div class="mt-5">

                                <?php if (!empty($demo)): ?>

                                    <a
                                        href="<?= htmlspecialchars($demo) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-blue-500/20 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-blue-500/25"
                                    >

                                        <span>
                                            Lihat Proyek
                                        </span>

                                        <i
                                            class="fa-solid fa-arrow-up-right-from-square text-[10px]"
                                        ></i>

                                    </a>

                                <?php else: ?>

                                    <div
                                        class="flex w-full items-center justify-center rounded-xl bg-slate-100 px-4 py-2.5 text-xs font-semibold text-slate-400 dark:bg-white/10"
                                    >

                                        Link belum tersedia

                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>


        <?php else: ?>


            <!-- =================================================
                 EMPTY STATE
            ================================================== -->

            <div
                class="mx-auto mt-10 max-w-lg rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm dark:border-white/10 dark:bg-slate-900"
            >

                <i
                    class="fa-regular fa-folder-open text-4xl text-blue-500"
                ></i>

                <h3
                    class="mt-4 text-lg font-bold text-slate-900 dark:text-white"
                >
                    Belum ada project
                </h3>

                <p
                    class="mt-2 text-sm text-slate-500 dark:text-slate-400"
                >
                    Project yang sudah dipublish akan muncul
                    di sini.
                </p>

            </div>


        <?php endif; ?>

    </div>

</section>