<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

include "../layouts/header.php";
include "../layouts/sidebar.php";
include "../layouts/navbar.php";


$stmt = $pdo->query("
    SELECT *
    FROM certificates
    ORDER BY sort_order ASC, issued_date DESC, created_at DESC
");

$certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<main class="mt-20 min-w-0 lg:ml-72 p-4 sm:p-6 lg:p-8">

    <!-- HEADER -->

    <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

        <div>

            <h1 class="text-3xl sm:text-4xl font-black text-slate-800">
                Certificates
            </h1>

            <p class="mt-2 text-sm sm:text-base text-slate-500">
                Kelola sertifikasi dan pencapaian yang tampil di portfolio.
            </p>

        </div>


        <a
            href="<?= BASE_URL ?>admin/certificates/create.php"
            class="inline-flex w-fit items-center justify-center gap-2
                   rounded-2xl bg-primary px-5 py-3
                   text-sm font-semibold text-white
                   shadow-lg shadow-primary/20
                   transition hover:bg-primary-700"
        >
            <i class="fa-solid fa-plus"></i>
            Tambah Sertifikat
        </a>

    </div>


    <!-- TABLE / CARDS -->

    <?php if (!empty($certificates)): ?>

        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">

            <?php foreach ($certificates as $certificate): ?>

                <?php

                $imageUrl = '';

                if (!empty($certificate['certificate_image'])) {

                    $imageUrl =
                        BASE_URL .
                        'uploads/certificates/thumbnail/' .
                        rawurlencode($certificate['certificate_image']);
                }

                ?>

                <article
                    class="overflow-hidden rounded-3xl
                           border border-slate-200
                           bg-white shadow-sm
                           transition hover:-translate-y-1
                           hover:shadow-xl"
                >

                    <!-- IMAGE -->

                    <div class="relative h-48 bg-slate-100">

                        <?php if ($imageUrl): ?>

                            <img
                                src="<?= htmlspecialchars($imageUrl) ?>"
                                alt="<?= htmlspecialchars($certificate['title']) ?>"
                                class="h-full w-full object-cover"
                            >

                        <?php else: ?>

                            <div
                                class="flex h-full w-full
                                       items-center justify-center
                                       text-slate-300"
                            >
                                <i class="fa-solid fa-certificate text-5xl"></i>
                            </div>

                        <?php endif; ?>


                        <!-- STATUS -->

                        <span
                            class="
                                absolute left-4 top-4
                                rounded-full px-3 py-1
                                text-[11px] font-bold

                                <?= $certificate['status'] === 'publish'
                                    ? 'bg-emerald-100 text-emerald-600'
                                    : 'bg-slate-200 text-slate-600'
                                ?>
                            "
                        >
                            <?= ucfirst($certificate['status']) ?>
                        </span>

                    </div>


                    <!-- CONTENT -->

                    <div class="p-5">

                        <h2
                            class="line-clamp-2
                                   text-lg font-black
                                   leading-snug text-slate-900"
                        >
                            <?= htmlspecialchars($certificate['title']) ?>
                        </h2>


                        <?php if (!empty($certificate['issuer'])): ?>

                            <p class="mt-2 text-sm font-semibold text-blue-600">
                                <?= htmlspecialchars($certificate['issuer']) ?>
                            </p>

                        <?php endif; ?>


                        <?php if (!empty($certificate['issued_date'])): ?>

                            <p class="mt-2 text-xs text-slate-400">
                                <i class="fa-regular fa-calendar mr-1"></i>

                                <?= date(
                                    'd M Y',
                                    strtotime($certificate['issued_date'])
                                ) ?>
                            </p>

                        <?php endif; ?>


                        <?php if (!empty($certificate['credential_id'])): ?>

                            <p
                                class="mt-2 truncate
                                       text-xs text-slate-500"
                            >
                                ID:
                                <?= htmlspecialchars($certificate['credential_id']) ?>
                            </p>

                        <?php endif; ?>


                        <!-- ACTIONS -->

                        <div class="mt-5 grid grid-cols-2 gap-2">

                            <a
                                href="<?= BASE_URL ?>admin/certificates/edit.php?id=<?= (int) $certificate['id'] ?>"
                                class="flex items-center justify-center gap-2
                                       rounded-xl border border-slate-200
                                       px-3 py-2.5
                                       text-xs font-semibold
                                       text-slate-600
                                       transition hover:bg-slate-50"
                            >
                                <i class="fa-solid fa-pen"></i>
                                Edit
                            </a>


                            <a
                                href="<?= BASE_URL ?>admin/certificates/delete.php?id=<?= (int) $certificate['id'] ?>"
                                class="
                                    btn-delete
                                    flex items-center justify-center gap-2
                                    rounded-xl bg-red-50
                                    px-3 py-2.5
                                    text-xs font-semibold text-red-500
                                    transition hover:bg-red-100
                                "
                                data-title="<?= htmlspecialchars($certificate['title']) ?>"
                            >
                                <i class="fa-solid fa-trash"></i>
                                Hapus
                            </a>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div
            class="rounded-3xl border border-dashed
                   border-slate-300 bg-white
                   px-6 py-16 text-center"
        >

            <div
                class="mx-auto flex h-16 w-16
                       items-center justify-center
                       rounded-2xl bg-blue-50
                       text-blue-600"
            >
                <i class="fa-solid fa-certificate text-2xl"></i>
            </div>

            <h2 class="mt-5 text-xl font-black text-slate-900">
                Belum Ada Sertifikat
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Tambahkan sertifikat pertama Anda.
            </p>

        </div>

    <?php endif; ?>

</main>


<?php include "../layouts/footer.php"; ?>