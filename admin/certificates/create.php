<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

include "../layouts/header.php";
include "../layouts/sidebar.php";
include "../layouts/navbar.php";

?>

<main class="mt-20 min-w-0 lg:ml-72 p-4 sm:p-6 lg:p-8">

    <!-- HEADER -->

    <div class="mb-8 flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

        <div>

            <h1 class="text-3xl sm:text-4xl font-black text-slate-800">
                Tambah Sertifikat
            </h1>

            <p class="mt-2 text-sm sm:text-base text-slate-500">
                Tambahkan sertifikasi atau pencapaian baru ke portfolio.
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
        action="<?= BASE_URL ?>admin/certificates/store.php"
        method="POST"
        enctype="multipart/form-data"
        class="grid min-w-0 grid-cols-1 gap-6 lg:grid-cols-3 lg:gap-8"
        novalidate
    >

        <!-- LEFT : IMAGE -->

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

                        <!-- PREVIEW -->

                        <div
                            id="previewContainer"
                            class="hidden"
                        >

                            <img
                                id="previewImage"
                                alt="Preview Sertifikat"
                                class="mx-auto h-56 w-full
                                       rounded-2xl object-cover
                                       shadow-lg"
                            >

                        </div>


                        <!-- PLACEHOLDER -->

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
                                Klik untuk memilih gambar sertifikat.
                            </p>

                            <p class="mt-4 text-xs leading-5 text-slate-400">
                                PNG • JPG • JPEG • WEBP
                                <br>
                                Maksimal 2 MB
                            </p>

                        </div>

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
                    Hapus Gambar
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
                            required
                            maxlength="255"
                            placeholder="Contoh: Web Development Fundamentals"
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
                                maxlength="150"
                                placeholder="Dicoding, Coursera, Google, dll."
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
                                <option value="publish">
                                    Publish
                                </option>

                                <option value="draft">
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
                                maxlength="150"
                                placeholder="Opsional"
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
                                maxlength="255"
                                placeholder="https://..."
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
                                class="w-full rounded-2xl border border-slate-200
                                       bg-white p-4 text-sm sm:text-base
                                       outline-none transition
                                       focus:border-primary
                                       focus:ring-2 focus:ring-primary/20"
                            >

                            <p class="mt-2 text-xs text-slate-400">
                                Kosongkan jika sertifikat tidak memiliki masa berlaku.
                            </p>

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
                            value="0"
                            min="0"
                            class="w-full rounded-2xl border border-slate-200
                                   bg-white p-4 text-sm sm:text-base
                                   outline-none transition
                                   focus:border-primary
                                   focus:ring-2 focus:ring-primary/20"
                        >

                        <p class="mt-2 text-xs text-slate-400">
                            Semakin kecil angkanya, semakin awal ditampilkan.
                        </p>

                    </div>


                    <!-- DESCRIPTION -->

                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            rows="6"
                            placeholder="Deskripsi singkat mengenai sertifikat atau kompetensi yang diperoleh..."
                            class="w-full resize-none rounded-2xl
                                   border border-slate-200 bg-white
                                   p-4 text-sm sm:text-base
                                   leading-7 outline-none transition
                                   focus:border-primary
                                   focus:ring-2 focus:ring-primary/20"
                        ></textarea>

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
                        <i class="fa-solid fa-floppy-disk"></i>

                        Simpan Sertifikat
                    </button>

                </div>

            </div>

        </div>

    </form>

</main>


<?php if (isset($_SESSION['error'])): ?>

<script>
document.addEventListener("DOMContentLoaded", function () {

    Swal.fire({
        icon: "error",
        title: "Oops...",
        text: <?= json_encode($_SESSION['error']) ?>,
        confirmButtonColor: "#EF4444"
    });

});
</script>

<?php unset($_SESSION['error']); ?>
<?php endif; ?>


<?php if (isset($_SESSION['success'])): ?>

<script>
document.addEventListener("DOMContentLoaded", function () {

    Swal.fire({
        icon: "success",
        title: "Berhasil",
        text: <?= json_encode($_SESSION['success']) ?>,
        confirmButtonColor: "#2563EB"
    });

});
</script>

<?php unset($_SESSION['success']); ?>
<?php endif; ?>


<?php include "../layouts/footer.php"; ?>