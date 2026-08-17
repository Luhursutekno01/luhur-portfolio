<?php

/*
|--------------------------------------------------------------------------
| EXPERIENCE SECTION
|--------------------------------------------------------------------------
| Data pengalaman diambil dari database.
|--------------------------------------------------------------------------
*/

$experiences = [];

try {

    $stmt = $pdo->query("
        SELECT *
        FROM experience
        ORDER BY id DESC
    ");

    $experiences = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $experiences = [];

}


/*
|--------------------------------------------------------------------------
| HELPER
|--------------------------------------------------------------------------
| Supaya tetap fleksibel jika nama kolom database berbeda.
|--------------------------------------------------------------------------
*/

function experienceValue(array $experience, array $fields, $default = '')
{
    foreach ($fields as $field) {

        if (
            isset($experience[$field]) &&
            $experience[$field] !== ''
        ) {
            return $experience[$field];
        }

    }

    return $default;
}

?>

<section
    id="experience"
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
        class="relative z-10 mx-auto w-full max-w-6xl px-5 sm:px-8 lg:px-10"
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
                KARIER
            </span>


            <h2
                class="text-4xl font-extrabold tracking-tight  sm:text-5xl dark:text-white"
            >
                Pengalaman
                <span
                   class="bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"
                >
                    Profesional
                </span>
            </h2>


            <p
                class="mx-auto mt-4 max-w-xl text-sm leading-7 sm:text-base text-slate-600"
            >
                Pengalaman profesional dan aktivitas yang
                membentuk perjalanan saya di bidang teknologi.
            </p>

        </div>


        <!-- =====================================================
             EXPERIENCE
        ====================================================== -->

        <?php if (!empty($experiences)): ?>

            <div
                class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-5"
            >

                <?php foreach ($experiences as $index => $experience): ?>

                    <?php

                    /*
                    |--------------------------------------------------------------------------
                    | DATA
                    |--------------------------------------------------------------------------
                    */

                    $company = experienceValue(
                        $experience,
                        [
                            'company',
                            'perusahaan',
                            'nama_perusahaan',
                            'organisasi',
                            'instansi'
                        ],
                        'Perusahaan'
                    );


                    $position = experienceValue(
                        $experience,
                        [
                            'position',
                            'posisi',
                            'jabatan',
                            'title',
                            'role'
                        ],
                        'Professional'
                    );


                    $description = experienceValue(
                        $experience,
                        [
                            'description',
                            'deskripsi',
                            'detail',
                            'content'
                        ],
                        ''
                    );


                    $location = experienceValue(
                        $experience,
                        [
                            'location',
                            'lokasi',
                            'tempat'
                        ],
                        ''
                    );


                    $start = experienceValue(
                        $experience,
                        [
                            'start_date',
                            'mulai',
                            'start',
                            'tanggal_mulai'
                        ],
                        ''
                    );


                    $end = experienceValue(
                        $experience,
                        [
                            'end_date',
                            'selesai',
                            'end',
                            'tanggal_selesai'
                        ],
                        ''
                    );


                    $logo = experienceValue(
                        $experience,
                        [
                            'logo',
                            'image',
                            'gambar',
                            'thumbnail'
                        ],
                        ''
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | STATUS / PERIOD
                    |--------------------------------------------------------------------------
                    */

                    $period = '';

                    if ($start && $end) {

                        $period = $start . ' — ' . $end;

                    } elseif ($start) {

                        $period = $start . ' — Sekarang';

                    } elseif ($end) {

                        $period = $end;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | LOGO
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
                                'uploads/experience/' .
                                $logo;

                        }

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | WARNA ICON
                    |--------------------------------------------------------------------------
                    */

                    $colors = [

                        [
                            'bg' => 'bg-blue-50 dark:bg-blue-400/10',
                            'text' => 'text-blue-600 dark:text-blue-400'
                        ],

                        [
                            'bg' => 'bg-cyan-50 dark:bg-cyan-400/10',
                            'text' => 'text-cyan-600 dark:text-cyan-400'
                        ],

                        [
                            'bg' => 'bg-emerald-50 dark:bg-emerald-400/10',
                            'text' => 'text-emerald-600 dark:text-emerald-400'
                        ],

                        [
                            'bg' => 'bg-purple-50 dark:bg-purple-400/10',
                            'text' => 'text-purple-600 dark:text-purple-400'
                        ],

                        [
                            'bg' => 'bg-amber-50 dark:bg-amber-400/10',
                            'text' => 'text-amber-600 dark:text-amber-400'
                        ]

                    ];


                    $color =
                        $colors[
                            $index % count($colors)
                        ];

                    ?>


                    <!-- =================================================
                         EXPERIENCE CARD
                    ================================================== -->

                    <article
                        class="group flex min-w-0 flex-col rounded-2xl border border-slate-200 bg-white/90 p-5 shadow-[0_10px_30px_rgba(30,100,180,0.06)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-white/[0.05]"
                    >


                        <!-- HEADER -->

                        <div
                            class="flex min-w-0 items-start gap-3"
                        >

                            <!-- LOGO -->

                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl <?= $color['bg'] ?> <?= $color['text'] ?>"
                            >

                                <?php if (!empty($logoUrl)): ?>

                                    <img
                                        src="<?= htmlspecialchars($logoUrl) ?>"
                                        alt="<?= htmlspecialchars($company) ?>"
                                        class="h-full w-full object-contain p-1.5"
                                        loading="lazy"
                                    >

                                <?php else: ?>

                                    <i
                                        class="fa-solid fa-briefcase"
                                    ></i>

                                <?php endif; ?>

                            </div>


                            <!-- TITLE -->

                            <div
                                class="min-w-0 flex-1"
                            >

                                <?php if (!empty($period)): ?>

                                    <span
                                        class="block truncate text-[10px] font-bold uppercase tracking-wider <?= $color['text'] ?>"
                                    >
                                        <?= htmlspecialchars($period) ?>
                                    </span>

                                <?php endif; ?>


                                <h3
                                    class="mt-1 break-words text-sm font-bold leading-5 text-slate-900 dark:text-white"
                                >
                                    <?= htmlspecialchars($position) ?>
                                </h3>


                                <p
                                    class="mt-0.5 break-words text-xs font-medium text-slate-600"
                                >
                                    <?= htmlspecialchars($company) ?>
                                </p>

                            </div>

                        </div>


                        <!-- =================================================
                             META
                        ================================================== -->

                        <?php if (!empty($location)): ?>

                            <div
                                class="mt-4 flex items-center gap-2 text-xs text-slate-600"
                            >

                                <i
                                    class="fa-solid fa-location-dot <?= $color['text'] ?>"
                                ></i>

                                <span class="break-words">
                                    <?= htmlspecialchars($location) ?>
                                </span>

                            </div>

                        <?php endif; ?>


                        <!-- =================================================
                             DESCRIPTION
                        ================================================== -->

                        <?php if (!empty($description)): ?>

                            <div
                                class="mt-4 border-t border-slate-100 pt-4 dark:border-white/10"
                            >

                                <p
                                    class="text-xs leading-5 text-slate-600"
                                >
                                    <?= nl2br(htmlspecialchars($description)) ?>
                                </p>

                            </div>

                        <?php endif; ?>


                        <!-- =================================================
                             BOTTOM
                        ================================================== -->

                        <div
                            class="mt-auto pt-5"
                        >

                            <div
                                class="h-1 w-10 rounded-full bg-gradient-to-r from-blue-500 to-cyan-400 transition-all duration-300 group-hover:w-16"
                            ></div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>


        <?php else: ?>


            <!-- =====================================================
                 EMPTY STATE
            ====================================================== -->

            <div
                class="mx-auto max-w-xl rounded-2xl border border-dashed border-slate-300 bg-white/70 px-6 py-10 text-center dark:border-white/10 dark:bg-white/[0.03]"
            >

                <div
                    class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-400/10 dark:text-blue-400"
                >

                    <i
                        class="fa-solid fa-briefcase text-xl"
                    ></i>

                </div>


                <h3
                    class="font-bold text-slate-800 dark:text-white"
                >
                    Belum ada pengalaman
                </h3>


                <p
                    class="mt-1 text-sm text-slate-500 dark:text-slate-400"
                >
                    Tambahkan pengalaman melalui dashboard admin.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>