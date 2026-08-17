<?php

/*
|--------------------------------------------------------------------------
| CERTIFICATES SECTION
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../includes/database.php';


/*
|--------------------------------------------------------------------------
| GET CERTIFICATES
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT *
    FROM certificates
    WHERE status = 'publish'
    ORDER BY sort_order ASC, issued_date DESC, created_at DESC
");

$certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| IMAGE URL
|--------------------------------------------------------------------------
*/

function certificateImageUrl($filename)
{
    if (empty($filename)) {
        return '';
    }

    $filename = trim($filename);

    if (filter_var($filename, FILTER_VALIDATE_URL)) {
        return $filename;
    }

    return BASE_URL
        . 'uploads/certificates/thumbnail/'
        . rawurlencode($filename);
}


/*
|--------------------------------------------------------------------------
| DATE FORMATTER
|--------------------------------------------------------------------------
*/

function certificateDate($date)
{
    if (empty($date)) {
        return '';
    }

    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return '';
    }

    return date('M Y', $timestamp);
}

?>


<section
    id="certificates"
    class="relative overflow-hidden py-20 sm:py-24 lg:py-28"
>

    <!-- BACKGROUND -->

    <div
        class="pointer-events-none absolute inset-0 -z-10"
        aria-hidden="true"
    >

        <div
            class="absolute -left-40 top-24 h-80 w-80 rounded-full bg-blue-100/50 blur-3xl"
        ></div>

        <div
            class="absolute -right-40 bottom-10 h-80 w-80 rounded-full bg-cyan-100/50 blur-3xl"
        ></div>

    </div>


    <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">

        <!-- =====================================================
             HEADING
        ====================================================== -->

        <div class="mx-auto mb-12 max-w-2xl text-center">

            <span
                class="mb-3 inline-block text-xs font-bold uppercase tracking-[0.22em] text-blue-600 dark:text-blue-400"
            >
                SERTIFIKASI
            </span>

            <h2
                class="text-4xl font-extrabold tracking-tight sm:text-5xl dark:text-white"
            >
                Sertifikat &

                <span
                    class="bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"
                >
                    Pencapaian
                </span>
            </h2>

            <p
                class="mx-auto mt-4 max-w-xl text-sm leading-7 text-slate-600 sm:text-base dark:text-slate-400"
            >
                Beberapa sertifikasi dan pencapaian yang mendukung
                kompetensi saya di bidang teknologi dan pengembangan digital.
            </p>

        </div>


        <!-- =====================================================
             GRID
        ====================================================== -->

        <?php if (!empty($certificates)): ?>

            <div
                class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"
            >

                <?php foreach ($certificates as $certificate): ?>

                    <?php

                    $image = certificateImageUrl(
                        $certificate['certificate_image'] ?? ''
                    );

                    $issuedDate = certificateDate(
                        $certificate['issued_date'] ?? ''
                    );

                    $expiredDate = certificateDate(
                        $certificate['expired_date'] ?? ''
                    );

                    ?>

                    <article
                        class="group flex h-full flex-col overflow-hidden rounded-3xl
                               border border-slate-200 bg-white
                               shadow-sm transition duration-300
                               hover:-translate-y-1 hover:shadow-xl"
                    >

                        <!-- =========================================
                             IMAGE
                        ========================================== -->

                        <div
                            class="relative aspect-[16/10] overflow-hidden bg-slate-100"
                        >

                            <?php if (!empty($image)): ?>

                                <img
                                    src="<?= htmlspecialchars($image) ?>"
                                    alt="<?= htmlspecialchars($certificate['title']) ?>"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                >

                            <?php else: ?>

                                <div
                                    class="flex h-full w-full items-center justify-center
                                           bg-gradient-to-br from-slate-100 to-blue-50"
                                >

                                    <i
                                        class="fa-solid fa-certificate text-5xl text-slate-300"
                                    ></i>

                                </div>

                            <?php endif; ?>


                            <!-- BADGE -->

                            <div
                                class="absolute left-4 top-4 inline-flex items-center gap-2
                                       rounded-full bg-white/90 px-3 py-1.5
                                       text-[10px] font-bold text-blue-600
                                       shadow-sm backdrop-blur"
                            >

                                <i class="fa-solid fa-award"></i>

                                Certificate

                            </div>

                        </div>


                        <!-- =========================================
                             CONTENT
                        ========================================== -->

                        <div class="flex flex-1 flex-col p-5">

                            <!-- ISSUER -->

                            <?php if (!empty($certificate['issuer'])): ?>

                                <p
                                    class="text-[11px] font-bold uppercase tracking-wide text-blue-600"
                                >
                                    <?= htmlspecialchars($certificate['issuer']) ?>
                                </p>

                            <?php endif; ?>


                            <!-- TITLE -->

                            <h3
                                class="mt-2 line-clamp-2 text-lg font-black
                                       leading-snug text-slate-900"
                            >
                                <?= htmlspecialchars($certificate['title']) ?>
                            </h3>


                            <!-- DESCRIPTION -->

                            <?php if (!empty($certificate['description'])): ?>

                                <div class="mt-3">

                                    <p
                                        id="certificate-desc-<?= $certificate['id'] ?>"
                                        class="line-clamp-3 text-sm leading-6 text-slate-500"
                                    >
                                        <?= nl2br(htmlspecialchars($certificate['description'])) ?>
                                    </p>

                                    <button
                                        type="button"
                                        onclick="
                                            const desc = document.getElementById(
                                                'certificate-desc-<?= $certificate['id'] ?>'
                                            );

                                            desc.classList.toggle('line-clamp-3');

                                            this.innerHTML = desc.classList.contains('line-clamp-3')
                                                ? 'Selengkapnya <i class=\'fa-solid fa-chevron-down ml-1\'></i>'
                                                : 'Lebih sedikit <i class=\'fa-solid fa-chevron-up ml-1\'></i>';
                                        "
                                        class="
                                            mt-2 inline-flex items-center
                                            text-xs font-bold text-blue-600
                                            transition hover:text-cyan-500
                                        "
                                    >
                                        Selengkapnya
                                        <i class="fa-solid fa-chevron-down ml-1"></i>
                                    </button>

                                </div>

                            <?php endif; ?>


                            <!-- META -->

                            <div class="mt-5 space-y-2">

                                <?php if ($issuedDate): ?>

                                    <div
                                        class="flex items-center gap-2 text-xs text-slate-500"
                                    >
                                        <i
                                            class="fa-regular fa-calendar w-4 text-blue-500"
                                        ></i>

                                        <span>
                                            Terbit <?= htmlspecialchars($issuedDate) ?>
                                        </span>
                                    </div>

                                <?php endif; ?>


                                <?php if ($expiredDate): ?>

                                    <div
                                        class="flex items-center gap-2 text-xs text-slate-500"
                                    >
                                        <i
                                            class="fa-regular fa-clock w-4 text-amber-500"
                                        ></i>

                                        <span>
                                            Berlaku hingga <?= htmlspecialchars($expiredDate) ?>
                                        </span>
                                    </div>

                                <?php endif; ?>


                                <?php if (!empty($certificate['credential_id'])): ?>

                                    <div
                                        class="flex items-center gap-2 text-xs text-slate-500"
                                    >
                                        <i
                                            class="fa-solid fa-fingerprint w-4 text-cyan-500"
                                        ></i>

                                        <span class="truncate">
                                            ID:
                                            <?= htmlspecialchars($certificate['credential_id']) ?>
                                        </span>
                                    </div>

                                <?php endif; ?>

                            </div>


                            <!-- ACTION -->

                            <div class="mt-auto pt-5">

                                <?php if (!empty($certificate['credential_url'])): ?>

                                    <a
                                        href="<?= htmlspecialchars($certificate['credential_url']) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="flex w-full items-center justify-center gap-2
                                               rounded-xl bg-gradient-to-r
                                               from-blue-600 to-cyan-500
                                               px-4 py-2.5
                                               text-xs font-bold text-white
                                               shadow-md shadow-blue-500/20
                                               transition hover:-translate-y-0.5
                                               hover:shadow-lg"
                                    >

                                        <span>
                                            Lihat Sertifikat
                                        </span>

                                        <i
                                            class="fa-solid fa-arrow-up-right-from-square text-[10px]"
                                        ></i>

                                    </a>

                                <?php else: ?>

                                    <div
                                        class="flex w-full items-center justify-center gap-2
                                               rounded-xl bg-slate-100
                                               px-4 py-2.5
                                               text-xs font-semibold text-slate-400"
                                    >

                                        <i class="fa-solid fa-circle-check"></i>

                                        Tersertifikasi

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
                class="mx-auto mt-12 max-w-lg rounded-3xl
                       border border-dashed border-slate-300
                       bg-white px-6 py-14 text-center"
            >

                <div
                    class="mx-auto flex h-16 w-16 items-center justify-center
                           rounded-2xl bg-blue-50 text-blue-600"
                >

                    <i class="fa-solid fa-certificate text-2xl"></i>

                </div>

                <h3
                    class="mt-5 text-xl font-black text-slate-900"
                >
                    Belum Ada Sertifikat
                </h3>

                <p
                    class="mt-2 text-sm leading-6 text-slate-500"
                >
                    Sertifikat yang sudah dipublish akan tampil di bagian ini.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>