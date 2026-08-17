<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];


$stmt = $pdo->prepare("
    SELECT *
    FROM certificates
    WHERE id = ?
");

$stmt->execute([$id]);

$certificate = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$certificate) {

    $_SESSION['error'] =
        'Sertifikat tidak ditemukan.';

    header("Location: index.php");
    exit;
}


include "../layouts/header.php";
include "../layouts/sidebar.php";
include "../layouts/navbar.php";

?>

<main class="mt-20 min-w-0 lg:ml-72 p-4 sm:p-6 lg:p-8">

    <!-- HEADER -->

    <div class="mb-8 flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

        <div>

            <h1 class="text-3xl sm:text-4xl font-black text-slate-800">
                Edit Sertifikat
            </h1>

            <p class="mt-2 text-sm sm:text-base text-slate-500">
                Perbarui informasi sertifikat.
            </p>

        </div>


        <a
            href="<?= BASE_URL ?>admin/certificates/"
            class="inline-flex w-fit items-center justify-center gap-2
                   rounded-2xl border border-slate-300
                   bg-white px-5 py-3
                   text-sm font-semibold text-slate-600
                   transition hover:bg-slate-50"
        >
            <i class="fa-solid fa-arrow-left"></i>

            Kembali
        </a>

    </div>


    <!-- FORM -->

    <form
        action="<?= BASE_URL ?>admin/certificates/update.php"
        method="POST"
        enctype="multipart/form-data"
        class="grid min-w-0 grid-cols-1 gap-6 lg:grid-cols-3 lg:gap-8"
        novalidate
    >

        <input
            type="hidden"
            name="id"
            value="<?= (int) $certificate['id'] ?>"
        >


        <!-- LEFT -->

        <div class="min-w-0">

            <div class="glass-card rounded-3xl p-5 sm:p-6 lg:sticky lg:top-28">

                <h2 class="mb-5 text-xl font-bold text-slate-800">
                    Gambar Sertifikat
                </h2>


                <label
                    id="dropArea"
                    for="thumbnail"
                    class="group block cursor-pointer"
                >

                    <div
                        class="rounded-3xl border-2 border-dashed
                               border-slate-300 p-5 sm:p-7
                               text-center transition
                               hover:border-primary hover:bg-primary/5"
                    >

                        <?php if (!empty($certificate['certificate_image'])): ?>

                            <div id="previewContainer">

                                <img
                                    id="previewImage"
                                    src="<?= BASE_URL ?>uploads/certificates/thumbnail/<?= htmlspecialchars($certificate['certificate_image']) ?>"
                                    alt="<?= htmlspecialchars($certificate['title']) ?>"
                                    class="mx-auto h-56 w-full rounded-2xl object-cover shadow-lg"
                                >

                            </div>

                            <div
                                id="uploadPlaceholder"
                                class="hidden"
                            >

                                <div
                                    class="mx-auto mb-5 flex h-20 w-20
                                           items-center justify-center
                                           rounded-full bg-primary/10"
                                >
                                    <i class="fa-solid fa-certificate text-4xl text-primary"></i>
                                </div>

                                <h3 class="text-lg font-bold text-slate-800">
                                    Upload Sertifikat
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    Klik untuk mengganti gambar.
                                </p>

                            </div>

                        <?php else: ?>

                            <div
                                id="previewContainer"
                                class="hidden"
                            >
                                <img
                                    id="previewImage"
                                    alt="Preview Sertifikat"
                                    class="mx-auto h-56 w-full rounded-2xl object-cover shadow-lg"
                                >
                            </div>

                            <div id="uploadPlaceholder">

                                <div
                                    class="mx-auto mb-5 flex h-20 w-20
                                           items-center justify-center
                                           rounded-full bg-primary/10"
                                >
                                    <i class="fa-solid fa-certificate text-4xl text-primary"></i>
                                </div>

                                <h3 class="text-lg font-bold text-slate-800">
                                    Upload Sertifikat
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    Klik untuk memilih gambar.
                                </p>

                            </div>

                        <?php endif; ?>

                    </div>

                </label>


                <input
                    type="file"
                    name="certificate_image"
                    id="thumbnail"
                    accept="image/png,image/jpeg,image/webp"
                    class="hidden"
                >


                <button
                    type="button"
                    id="removeImage"
                    class="mt-4 hidden w-full rounded-2xl
                           bg-red-500 py-3
                           text-sm font-semibold text-white
                           transition hover:bg-red-600"
                >
                    <i class="fa-solid fa-trash mr-2"></i>

                    Hapus Preview
                </button>

            </div>

        </div>


        <!-- RIGHT -->

        <div class="min-w-0 lg:col-span-2">

            <div class="glass-card rounded-3xl p-5 sm:p-6 lg:p-8">

                <h2 class="mb-6 text-xl sm:text-2xl font-bold text-slate-800">
                    Informasi Sertifikat
                </h2>


                <div class="space-y-6">


                    <!-- TITLE -->

                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Judul Sertifikat
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="<?= htmlspecialchars($certificate['title']) ?>"
                            required
                            maxlength="255"
                            class="w-full rounded-2xl border border-slate-200
                                   bg-white p-4 text-sm sm:text-base
                                   outline-none transition
                                   focus:border-primary
                                   focus:ring-2 focus:ring-primary/20"
                        >

                    </div>


                    <!-- ISSUER + STATUS -->

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        <div>

                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Penerbit
                            </label>

                            <input
                                type="text"
                                name="issuer"
                                value="<?= htmlspecialchars($certificate['issuer'] ?? '') ?>"
                                maxlength="150"
                                class="w-full rounded-2xl border border-slate-200
                                       bg-white p-4 text-sm sm:text-base
                                       outline-none transition
                                       focus:border-primary
                                       focus:ring-2 focus:ring-primary/20"
                            >

                        </div>


                        <div>

                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Status
                            </label>

                            <select
                                name="status"
                                class="w-full rounded-2xl border border-slate-200
                                       bg-white p-4 text-sm sm:text-base
                                       outline-none transition
                                       focus:border-primary
                                       focus:ring-2 focus:ring-primary/20"
                            >

                                <option
                                    value="publish"
                                    <?= $certificate['status'] === 'publish' ? 'selected' : '' ?>
                                >
                                    Publish
                                </option>

                                <option
                                    value="draft"
                                    <?= $certificate['status'] === 'draft' ? 'selected' : '' ?>
                                >
                                    Draft
                                </option>

                            </select>

                        </div>

                    </div>


                    <!-- CREDENTIAL -->

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        <div>

                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Credential ID
                            </label>

                            <input
                                type="text"
                                name="credential_id"
                                value="<?= htmlspecialchars($certificate['credential_id'] ?? '') ?>"
                                maxlength="150"
                                class="w-full rounded-2xl border border-slate-200
                                       bg-white p-4 text-sm sm:text-base
                                       outline-none transition
                                       focus:border-primary
                                       focus:ring-2 focus:ring-primary/20"
                            >

                        </div>


                        <div>

                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                URL Verifikasi
                            </label>

                            <input
                                type="url"
                                name="credential_url"
                                value="<?= htmlspecialchars($certificate['credential_url'] ?? '') ?>"
                                maxlength="255"
                                class="w-full rounded-2xl border border-slate-200
                                       bg-white p-4 text-sm sm:text-base
                                       outline-none transition
                                       focus:border-primary
                                       focus:ring-2 focus:ring-primary/20"
                            >

                        </div>

                    </div>


                    <!-- DATE -->

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        <div>

                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Tanggal Terbit
                            </label>

                            <input
                                type="date"
                                name="issued_date"
                                value="<?= htmlspecialchars($certificate['issued_date'] ?? '') ?>"
                                class="w-full rounded-2xl border border-slate-200
                                       bg-white p-4 text-sm sm:text-base
                                       outline-none transition
                                       focus:border-primary
                                       focus:ring-2 focus:ring-primary/20"
                            >

                        </div>


                        <div>

                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Tanggal Kedaluwarsa
                            </label>

                            <input
                                type="date"
                                name="expired_date"
                                value="<?= htmlspecialchars($certificate['expired_date'] ?? '') ?>"
                                class="w-full rounded-2xl border border-slate-200
                                       bg-white p-4 text-sm sm:text-base
                                       outline-none transition
                                       focus:border-primary
                                       focus:ring-2 focus:ring-primary/20"
                            >

                        </div>

                    </div>


                    <!-- SORT -->

                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Urutan Tampil
                        </label>

                        <input
                            type="number"
                            name="sort_order"
                            value="<?= (int) $certificate['sort_order'] ?>"
                            min="0"
                            class="w-full rounded-2xl border border-slate-200
                                   bg-white p-4 text-sm sm:text-base
                                   outline-none transition
                                   focus:border-primary
                                   focus:ring-2 focus:ring-primary/20"
                        >

                    </div>


                    <!-- DESCRIPTION -->

                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            rows="6"
                            class="w-full resize-none rounded-2xl
                                   border border-slate-200 bg-white
                                   p-4 text-sm sm:text-base
                                   leading-7 outline-none transition
                                   focus:border-primary
                                   focus:ring-2 focus:ring-primary/20"
                        ><?= htmlspecialchars($certificate['description'] ?? '') ?></textarea>

                    </div>


                    <!-- SUBMIT -->

                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2
                               rounded-2xl bg-primary py-4
                               text-sm font-semibold text-white
                               shadow-lg shadow-primary/20
                               transition hover:bg-primary-700
                               active:scale-[0.99]"
                    >
                        <i class="fa-solid fa-pen-to-square"></i>

                        Update Sertifikat
                    </button>

                </div>

            </div>

        </div>

    </form>

</main>


<?php include "../layouts/footer.php"; ?>