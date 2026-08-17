<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

include "../layouts/header.php";
include "../layouts/sidebar.php";
include "../layouts/navbar.php";

$stmt = $pdo->query("SELECT * FROM project_categories ORDER BY nama ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<main class="mt-20 lg:ml-72 p-5 lg:p-8">

    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

        <div>

            <h1 class="text-4xl font-black text-slate-800">

                Tambah Project

            </h1>

            <p class="text-slate-500 mt-2">

                Tambahkan project baru ke portfolio Anda.

            </p>

        </div>

        <a href="<?= BASE_URL ?>admin/projects/" class="px-6 py-3 rounded-2xl border border-slate-300 hover:bg-slate-100 transition">

            <i class="fa-solid fa-arrow-left mr-2"></i>

            Kembali

        </a>

    </div>

    <form action="<?= BASE_URL ?>admin/projects/store.php" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-3 gap-8" novalidate>

        <!-- LEFT -->

        <div>

            <div class="glass-card rounded-3xl p-6 sticky top-28">

                <h2 class="text-xl font-bold mb-6">

                    Thumbnail Project

                </h2>

                <label id="dropArea" for="thumbnail" class="group cursor-pointer block">

                    <div class="border-2 border-dashed border-slate-300 rounded-3xl p-10 text-center transition hover:border-primary hover:bg-primary/5">

                        <div id="previewContainer" class="hidden">

                            <img id="previewImage" class="w-full h-64 object-cover rounded-2xl shadow-lg">

                        </div>

                        <div id="uploadPlaceholder">

                            <div class="w-24 h-24 mx-auto rounded-full bg-primary/10 flex items-center justify-center mb-6">

                                <i class="fa-solid fa-image text-5xl text-primary"></i>

                            </div>

                            <h3 class="text-lg font-bold">

                                Upload Thumbnail

                            </h3>

                            <p class="text-slate-500 mt-2">

                                Drag & Drop atau Klik untuk memilih gambar

                            </p>

                            <p class="text-xs text-slate-400 mt-4">

                                PNG • JPG • WEBP

                                <br>

                                Maksimal 2 MB

                            </p>

                        </div>

                    </div>

                </label>

                <input type="file" name="thumbnail" id="thumbnail" accept="image/*" class="hidden">

                <button type="button" id="removeImage" class="hidden mt-5 w-full rounded-2xl bg-red-500 py-3 text-white hover:bg-red-600 transition">

                    <i class="fa-solid fa-trash mr-2"></i>

                    Hapus Gambar

                </button>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="lg:col-span-2">

            <div class="glass-card rounded-3xl p-8 space-y-6">

                <h2 class="text-2xl font-bold">

                    Informasi Project

                </h2>

                <div>

                    <label class="block font-semibold mb-2">

                        Judul Project

                    </label>

                    <input type="text" name="title" required class="w-full rounded-2xl border border-slate-200 p-4 outline-none focus:ring-2 focus:ring-primary">

                </div>

                <div>

                    <label class="block font-semibold mb-2">

                        Slug

                    </label>

                    <input type="text" id="slug" name="slug" readonly class="w-full rounded-2xl border border-slate-200 bg-slate-100 p-4">

                </div>

                <div>

                    <label class="block font-semibold mb-2">

                        Deskripsi Singkat

                    </label>

                    <textarea name="short_description" rows="3" maxlength="180" class="w-full rounded-2xl border border-slate-200 p-4 resize-none" placeholder="Ringkasan singkat project..."></textarea>

                </div>

                <div class="grid md:grid-cols-2 gap-6">

                    <div>

                        <label class="block font-semibold mb-2">

                            Kategori

                        </label>

                        <select name="category" class="w-full rounded-2xl border border-slate-200 p-4">

                            <?php foreach($categories as $category): ?>

                                <option value="<?= $category['id']; ?>">

                                    <?= htmlspecialchars($category['nama']); ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div>

                        <label class="block font-semibold mb-2">

                            Status

                        </label>

                        <select name="status" class="w-full rounded-2xl border border-slate-200 p-4">

                            <option value="publish">Publish</option>

                            <option value="draft">Draft</option>

                        </select>

                    </div>

                </div>

                <div>

                    <label class="block font-semibold mb-2">

                        Teknologi

                    </label>

                    <input type="text" name="technology" placeholder="HTML, CSS, JavaScript, PHP" class="w-full rounded-2xl border border-slate-200 p-4">

                </div>

                <div>

                    <label class="block font-semibold mb-2">

                        Github URL

                    </label>

                    <input type="url" name="github" class="w-full rounded-2xl border border-slate-200 p-4">

                </div>

                <div>

                    <label class="block font-semibold mb-2">

                        Demo URL

                    </label>

                    <input type="url" name="demo" class="w-full rounded-2xl border border-slate-200 p-4">

                </div>

                <div>

                    <label class="block font-semibold mb-2">

                        Deskripsi Lengkap

                    </label>

                    <textarea rows="8" name="description" class="w-full rounded-2xl border border-slate-200 p-4 resize-none"></textarea>

                </div>

                <button type="submit" class="w-full rounded-2xl bg-primary py-4 font-semibold text-white transition hover:bg-primary-700">

                    <i class="fa-solid fa-floppy-disk mr-2"></i>

                    Simpan Project

                </button>

            </div>

        </div>

    </form>

</main>



<?php if(isset($_SESSION['error'])): ?>

<script>

document.addEventListener("DOMContentLoaded",function(){

Swal.fire({

icon:"error",

title:"Oops...",

text:"<?= $_SESSION['error']; ?>",

confirmButtonColor:"#EF4444"

});

});

</script>

<?php unset($_SESSION['error']); ?>

<?php endif; ?>

<?php include "../layouts/footer.php"; ?>