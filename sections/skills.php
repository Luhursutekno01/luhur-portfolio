<?php

/*
|--------------------------------------------------------------------------
| SKILLS SECTION
|--------------------------------------------------------------------------
| Data diambil dari tabel skills
|--------------------------------------------------------------------------
*/

$skills = [];

try {

    $stmt = $pdo->query("
        SELECT *
        FROM skills
        ORDER BY id ASC
    ");

    $skills = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $skills = [];

}


/*
|--------------------------------------------------------------------------
| HELPER
|--------------------------------------------------------------------------
| Mengambil nilai dari beberapa kemungkinan nama kolom.
|--------------------------------------------------------------------------
*/

function skillValue(array $skill, array $fields, $default = '')
{
    foreach ($fields as $field) {

        if (
            isset($skill[$field]) &&
            $skill[$field] !== ''
        ) {
            return $skill[$field];
        }

    }

    return $default;
}

?>

<section
    id="skills"
    class="relative overflow-hidden py-20 sm:py-24"
>

    <!-- =========================================================
         BACKGROUND
    ========================================================== -->

    <div
        class="pointer-events-none absolute -left-40 top-32 h-96 w-96 rounded-full bg-blue-400/10 blur-3xl"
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
                KEAHLIAN
            </span>


            <h2
                class="text-4xl font-extrabold tracking-tight  sm:text-5xl dark:text-white"
            >
                Skill &amp; Keahlian
                <span
                    class="bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"
                >
                    Technical
                </span>
            </h2>


            <p
                class="mx-auto mt-4 max-w-xl text-sm leading-7 sm:text-base text-slate-600"
            >
                Teknologi dan keahlian yang saya gunakan
                dalam membangun solusi digital.
            </p>

        </div>


        <!-- =====================================================
             SKILLS GRID
        ====================================================== -->

        <?php if (!empty($skills)): ?>

            <div
                class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"
            >

                <?php foreach ($skills as $skill): ?>

                    <?php

                    /*
                    |--------------------------------------------------------------------------
                    | NAMA SKILL
                    |--------------------------------------------------------------------------
                    */

                    $skillName = skillValue(
                        $skill,
                        [
                            'name',
                            'nama',
                            'skill',
                            'title',
                            'judul'
                        ],
                        'Skill'
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | LEVEL / PERSENTASE
                    |--------------------------------------------------------------------------
                    */

                    $skillLevel = skillValue(
                        $skill,
                        [
                            'percentage',
                            'persentase',
                            'progress',
                            'level',
                            'nilai'
                        ],
                        80
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | NORMALISASI LEVEL
                    |--------------------------------------------------------------------------
                    */

                    $skillLevel = (int) $skillLevel;

                    if ($skillLevel < 0) {
                        $skillLevel = 0;
                    }

                    if ($skillLevel > 100) {
                        $skillLevel = 100;
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | ICON
                    |--------------------------------------------------------------------------
                    */

                    $skillIcon = skillValue(
                        $skill,
                        [
                            'icon',
                            'ikon',
                            'icon_class'
                        ],
                        'fa-solid fa-code'
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | WARNA
                    |--------------------------------------------------------------------------
                    */

                    $colorClasses = [
                        [
                            'bg'   => 'bg-blue-50 dark:bg-blue-400/10',
                            'text' => 'text-blue-600 dark:text-blue-400',
                            'bar'  => 'bg-blue-500'
                        ],
                        [
                            'bg'   => 'bg-cyan-50 dark:bg-cyan-400/10',
                            'text' => 'text-cyan-600 dark:text-cyan-400',
                            'bar'  => 'bg-cyan-500'
                        ],
                        [
                            'bg'   => 'bg-amber-50 dark:bg-amber-400/10',
                            'text' => 'text-amber-600 dark:text-amber-400',
                            'bar'  => 'bg-amber-500'
                        ],
                        [
                            'bg'   => 'bg-red-50 dark:bg-red-400/10',
                            'text' => 'text-red-500 dark:text-red-400',
                            'bar'  => 'bg-red-500'
                        ],
                        [
                            'bg'   => 'bg-indigo-50 dark:bg-indigo-400/10',
                            'text' => 'text-indigo-600 dark:text-indigo-400',
                            'bar'  => 'bg-indigo-500'
                        ],
                        [
                            'bg'   => 'bg-yellow-50 dark:bg-yellow-400/10',
                            'text' => 'text-yellow-600 dark:text-yellow-400',
                            'bar'  => 'bg-yellow-500'
                        ],
                        [
                            'bg'   => 'bg-orange-50 dark:bg-orange-400/10',
                            'text' => 'text-orange-600 dark:text-orange-400',
                            'bar'  => 'bg-orange-500'
                        ],
                        [
                            'bg'   => 'bg-purple-50 dark:bg-purple-400/10',
                            'text' => 'text-purple-600 dark:text-purple-400',
                            'bar'  => 'bg-purple-500'
                        ],
                        [
                            'bg'   => 'bg-teal-50 dark:bg-teal-400/10',
                            'text' => 'text-teal-600 dark:text-teal-400',
                            'bar'  => 'bg-teal-500'
                        ]
                    ];


                    $color =
                        $colorClasses[
                            $skill['id'] % count($colorClasses)
                        ];

                    ?>

                    <!-- =================================================
                         SKILL CARD
                    ================================================== -->

                    <div
                        class="group rounded-2xl border border-slate-200 bg-white/80 p-4 shadow-[0_10px_30px_rgba(30,100,180,0.06)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-white/[0.05]"
                    >

                        <!-- HEADER -->

                        <div
                            class="flex items-center justify-between gap-3"
                        >

                            <div
                                class="flex min-w-0 items-center gap-3"
                            >

                                <!-- ICON -->

                                <div
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg <?= $color['bg'] ?> <?= $color['text'] ?>"
                                >

                                    <i
                                        class="<?= htmlspecialchars($skillIcon) ?>"
                                    ></i>

                                </div>


                                <!-- NAME -->

                                <span
                                    class="truncate text-sm font-bold text-slate-800 dark:text-white"
                                >
                                    <?= htmlspecialchars($skillName) ?>
                                </span>

                            </div>


                            <!-- PERCENTAGE -->

                            <span
                                class="shrink-0 text-xs font-bold <?= $color['text'] ?>"
                            >
                                <?= $skillLevel ?>%
                            </span>

                        </div>


                        <!-- PROGRESS -->

                        <div
                            class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100 dark:bg-white/10"
                        >

                            <div
                                class="h-full rounded-full <?= $color['bar'] ?> transition-all duration-700"
                                style="width: <?= $skillLevel ?>%;"
                            ></div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>


        <?php else: ?>

            <!-- =================================================
                 EMPTY STATE
            ================================================== -->

            <div
                class="mx-auto max-w-xl rounded-2xl border border-dashed border-slate-300 bg-white/60 px-6 py-10 text-center dark:border-white/10 dark:bg-white/[0.03]"
            >

                <div
                    class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-400/10 dark:text-blue-400"
                >

                    <i class="fa-solid fa-code text-xl"></i>

                </div>


                <h3
                    class="font-bold text-slate-800 dark:text-white"
                >
                    Belum ada skill
                </h3>


                <p
                    class="mt-1 text-sm text-slate-500 dark:text-slate-400"
                >
                    Tambahkan data skill melalui dashboard admin.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>