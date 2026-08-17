<?php

/*
|--------------------------------------------------------------------------
| EDUCATION SECTION
|--------------------------------------------------------------------------
| Data pendidikan diambil langsung dari database.
|--------------------------------------------------------------------------
*/

$educations = [];

try {

    $stmt = $pdo->query("
        SELECT
            id,
            sekolah,
            jurusan,
            jenjang,
            lokasi,
            mulai,
            selesai,
            deskripsi,
            logo
        FROM education
        ORDER BY mulai DESC, id DESC
    ");

    $educations = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $educations = [];

}

?>

<section
    id="education"
    class="relative overflow-hidden py-20 sm:py-24"
>

    <!-- =========================================================
         BACKGROUND
    ========================================================== -->

    <div
        class="pointer-events-none absolute -left-40 top-20 h-96 w-96 rounded-full bg-blue-400/10 blur-3xl"
    ></div>

    <div
        class="pointer-events-none absolute -right-40 bottom-20 h-96 w-96 rounded-full bg-cyan-400/10 blur-3xl"
    ></div>


    <!-- =========================================================
         CONTAINER
    ========================================================== -->

    <div
        class="relative z-10 mx-auto w-full max-w-5xl px-5 sm:px-8 lg:px-10"
    >


        <!-- =====================================================
             HEADING
        ====================================================== -->

        <div
            class="mx-auto mb-12 max-w-2xl text-center"
        >

            <span
                class="mb-3 inline-block text-xs font-bold uppercase tracking-[0.22em] text-blue-600 dark:text-blue-400"
            >
                PERJALANAN
            </span>


            <h2
                class="text-4xl font-extrabold tracking-tight  sm:text-5xl dark:text-white"
            >
                Timeline
                <span
                    class="bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"
                >
                    Pendidikan
                </span>
            </h2>


            <p
                 class="mx-auto mt-4 max-w-xl text-sm leading-7 sm:text-base text-slate-600"
            >
                Perjalanan pendidikan dan proses belajar
                yang membentuk pengalaman saya.
            </p>

        </div>


        <!-- =====================================================
             EMPTY STATE
        ====================================================== -->

        <?php if (empty($educations)): ?>

            <div
                class="mx-auto max-w-xl rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-10 text-center dark:border-white/10 dark:bg-white/[0.03]"
            >

                <div
                    class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-400/10 dark:text-blue-400"
                >

                    <i class="fa-solid fa-graduation-cap text-xl"></i>

                </div>


                <h3
                    class="font-bold text-slate-800 dark:text-white"
                >
                    Belum ada data pendidikan
                </h3>


                <p
                    class="mt-1 text-sm text-slate-500 dark:text-slate-400"
                >
                    Tambahkan data pendidikan melalui dashboard admin.
                </p>

            </div>


        <?php else: ?>


            <!-- =================================================
                 TIMELINE
            ================================================== -->

            <div
                 class="relative mx-auto w-full max-w-4xl"
            >

                <!-- VERTICAL LINE -->

                <div
                    class="absolute left-4 top-2 bottom-2 w-px bg-gradient-to-b from-blue-500 via-cyan-400 to-transparent sm:left-1/2 sm:-translate-x-1/2"
                    aria-hidden="true"
                ></div>


                <?php foreach ($educations as $index => $education): ?>

                    <?php

                    $school = $education['sekolah'] ?? 'Institusi Pendidikan';

                    $major = $education['jurusan'] ?? '';

                    $level = $education['jenjang'] ?? '';

                    $location = $education['lokasi'] ?? '';

                    $start = $education['mulai'] ?? '';

                    $end = $education['selesai'] ?? '';

                    $description = $education['deskripsi'] ?? '';

                    $logo = $education['logo'] ?? '';


                    /*
                    |--------------------------------------------------------------------------
                    | PERIODE
                    |--------------------------------------------------------------------------
                    */

                    $period = '';

                    if (!empty($start) && !empty($end)) {

                        $period = $start . ' — ' . $end;

                    } elseif (!empty($start)) {

                        $period = $start . ' — Sekarang';

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | LOGO URL
                    |--------------------------------------------------------------------------
                    */

                    $logoUrl = '';

                    if (!empty($logo)) {

                        if (
                            str_starts_with($logo, 'http://') ||
                            str_starts_with($logo, 'https://')
                        ) {

                            $logoUrl = $logo;

                        } elseif (
                            str_starts_with($logo, 'uploads/')
                        ) {

                            $logoUrl = BASE_URL . $logo;

                        } else {

                            $logoUrl =
                                BASE_URL .
                                'uploads/education/logo/' .
                                $logo;

                        }

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | POSISI TIMELINE
                    |--------------------------------------------------------------------------
                    */

                    $isEven = ($index % 2 === 0);

                    ?>

                    <!-- =================================================
                         TIMELINE ITEM
                    ================================================== -->

                    <div
                        class="relative mb-6 grid grid-cols-1 gap-4 last:mb-0 sm:mb-8 sm:grid-cols-2 sm:gap-12"
                    >


                        <!-- =================================================
                             DESKTOP LEFT / RIGHT
                        ================================================== -->

                        <?php if ($isEven): ?>

                            <!-- CARD LEFT -->

                            <div class="w-full sm:pr-0">

                                <div
                                    class="rounded-2xl border border-slate-200 bg-white/90 p-5 shadow-[0_10px_30px_rgba(30,100,180,0.06)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-white/[0.05]"
                                >

                                    <!-- HEADER -->

                                    <div
                                        class="flex items-start gap-3"
                                    >

                                        <div
                                            class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-400/10 dark:text-blue-400"
                                        >

                                            <?php if (!empty($logoUrl)): ?>

                                                <img
                                                    src="<?= htmlspecialchars($logoUrl) ?>"
                                                    alt="<?= htmlspecialchars($school) ?>"
                                                    class="h-full w-full object-contain p-1"
                                                    loading="lazy"
                                                >

                                            <?php else: ?>

                                                <i
                                                    class="fa-solid fa-graduation-cap"
                                                ></i>

                                            <?php endif; ?>

                                        </div>


                                        <div class="min-w-0">

                                            <span
                                                class="text-[10px] font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400"
                                            >
                                                <?= htmlspecialchars($period) ?>
                                            </span>


                                            <h3
                                                class="mt-1 text-sm font-bold text-slate-900 dark:text-white"
                                            >
                                                <?= htmlspecialchars($school) ?>
                                            </h3>

                                        </div>

                                    </div>


                                    <!-- DETAILS -->

                                    <div
                                        class="mt-4 space-y-2 text-xs text-slate-600 dark:text-slate-600"
                                    >

                                        <?php if (!empty($level)): ?>

                                            <div class="flex items-center gap-2">

                                                <i class="fa-solid fa-graduation-cap w-4 text-blue-500"></i>

                                                <span>
                                                    <?= htmlspecialchars($level) ?>
                                                </span>

                                            </div>

                                        <?php endif; ?>


                                        <?php if (!empty($major)): ?>

                                            <div class="flex items-center gap-2">

                                                <i class="fa-solid fa-book-open w-4 text-cyan-500"></i>

                                                <span>
                                                    <?= htmlspecialchars($major) ?>
                                                </span>

                                            </div>

                                        <?php endif; ?>


                                        <?php if (!empty($location)): ?>

                                            <div class="flex items-center gap-2">

                                                <i class="fa-solid fa-location-dot w-4 text-slate-400"></i>

                                                <span>
                                                    <?= htmlspecialchars($location) ?>
                                                </span>

                                            </div>

                                        <?php endif; ?>

                                    </div>


                                    <?php if (!empty($description)): ?>

                                        <p
                                            class="mt-4 text-xs leading-6 text-slate-500 dark:text-slate-400"
                                        >
                                            <?= nl2br(htmlspecialchars($description)) ?>
                                        </p>

                                    <?php endif; ?>

                                </div>

                            </div>


                            <!-- EMPTY RIGHT -->

                            <div class="hidden sm:block"></div>


                        <?php else: ?>


                            <!-- EMPTY LEFT -->

                            <div class="hidden sm:block"></div>


                            <!-- CARD RIGHT -->

                            <div class="w-full sm:pl-0">

                                <div
                                    class="rounded-2xl border border-slate-200 bg-white/90 p-5 shadow-[0_10px_30px_rgba(30,100,180,0.06)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-white/[0.05]"
                                >

                                    <!-- HEADER -->

                                    <div
                                        class="flex items-start gap-3"
                                    >

                                        <div
                                            class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-cyan-50 text-cyan-600 dark:bg-cyan-400/10 dark:text-cyan-400"
                                        >

                                            <?php if (!empty($logoUrl)): ?>

                                                <img
                                                    src="<?= htmlspecialchars($logoUrl) ?>"
                                                    alt="<?= htmlspecialchars($school) ?>"
                                                    class="h-full w-full object-contain p-1"
                                                    loading="lazy"
                                                >

                                            <?php else: ?>

                                                <i
                                                    class="fa-solid fa-graduation-cap"
                                                ></i>

                                            <?php endif; ?>

                                        </div>


                                        <div class="min-w-0">

                                            <span
                                                class="text-[10px] font-bold uppercase tracking-wider text-cyan-600 dark:text-cyan-400"
                                            >
                                                <?= htmlspecialchars($period) ?>
                                            </span>


                                            <h3
                                                class="mt-1 text-sm font-bold text-slate-900 dark:text-white"
                                            >
                                                <?= htmlspecialchars($school) ?>
                                            </h3>

                                        </div>

                                    </div>


                                    <!-- DETAILS -->

                                    <div
                                        class="mt-4 space-y-2 text-xs text-slate-600 dark:text-slate-400"
                                    >

                                        <?php if (!empty($level)): ?>

                                            <div class="flex items-center gap-2">

                                                <i class="fa-solid fa-graduation-cap w-4 text-cyan-500"></i>

                                                <span>
                                                    <?= htmlspecialchars($level) ?>
                                                </span>

                                            </div>

                                        <?php endif; ?>


                                        <?php if (!empty($major)): ?>

                                            <div class="flex items-center gap-2">

                                                <i class="fa-solid fa-book-open w-4 text-blue-500"></i>

                                                <span>
                                                    <?= htmlspecialchars($major) ?>
                                                </span>

                                            </div>

                                        <?php endif; ?>


                                        <?php if (!empty($location)): ?>

                                            <div class="flex items-center gap-2">

                                                <i class="fa-solid fa-location-dot w-4 text-slate-400"></i>

                                                <span>
                                                    <?= htmlspecialchars($location) ?>
                                                </span>

                                            </div>

                                        <?php endif; ?>

                                    </div>


                                    <?php if (!empty($description)): ?>

                                        <p
                                            class="mt-4 text-xs leading-6 text-slate-600 dark:text-slate-600"
                                        >
                                            <?= nl2br(htmlspecialchars($description)) ?>
                                        </p>

                                    <?php endif; ?>

                                </div>

                            </div>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

</section>