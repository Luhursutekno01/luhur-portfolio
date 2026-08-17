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
    FROM articles
    WHERE id = ?
");

$stmt->execute([$id]);

$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {

    $_SESSION['error'] = "Artikel tidak ditemukan.";

    header("Location: index.php");
    exit;
}

$stmt = $pdo->query("
    SELECT *
    FROM blog_categories
    ORDER BY nama ASC
");

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "../layouts/header.php";
include "../layouts/sidebar.php";
include "../layouts/navbar.php";

?>

<main class="mt-20 lg:ml-72 p-4 sm:p-6 lg:p-8">

    <!-- =====================================================
         HEADER
    ====================================================== -->

    <div class="mb-8 flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

        <div>

            <h1 class="text-3xl sm:text-4xl font-black text-slate-800">
                Edit Artikel
            </h1>

            <p class="mt-2 text-sm sm:text-base text-slate-500">
                Perbarui informasi artikel Anda.
            </p>

        </div>

        <a
            href="<?= BASE_URL ?>admin/articles/"
            class="inline-flex w-fit items-center justify-center rounded-2xl
                   border border-slate-200 bg-white px-5 py-3
                   text-sm font-semibold text-slate-600
                   transition hover:bg-slate-50"
        >

            <i class="fa-solid fa-arrow-left mr-2"></i>

            Kembali

        </a>

    </div>


    <!-- =====================================================
         FORM
    ====================================================== -->

    <form
        action="<?= BASE_URL ?>admin/articles/update.php"
        method="POST"
        enctype="multipart/form-data"
        class="grid min-w-0 grid-cols-1 gap-6 lg:grid-cols-3 lg:gap-8"
        novalidate
    >

        <input
            type="hidden"
            name="id"
            value="<?= (int) $article['id']; ?>"
        >


        <!-- =================================================
             LEFT : THUMBNAIL
        ================================================== -->

        <div class="w-full min-w-0">

            <div
                class="glass-card w-full rounded-3xl p-5 sm:p-6
                       lg:sticky lg:top-28"
            >

                <h2 class="mb-5 text-xl font-bold text-slate-800">
                    Thumbnail Artikel
                </h2>


                <label
                    id="dropArea"
                    for="thumbnail"
                    class="group block w-full cursor-pointer"
                >

                    <div
                        class="rounded-3xl border-2 border-dashed
                               border-slate-300 p-4 sm:p-6 lg:p-8
                               text-center transition
                               hover:border-primary hover:bg-primary/5"
                    >

                        <?php if (!empty($article['thumbnail'])): ?>

                            <!-- CURRENT IMAGE -->

                            <div id="previewContainer">

                                <img
                                    id="previewImage"
                                    src="<?= BASE_URL ?>uploads/articles/thumbnail/<?= htmlspecialchars($article['thumbnail']); ?>"
                                    alt="<?= htmlspecialchars($article['judul']); ?>"
                                    class="mx-auto h-48 w-full max-w-md
                                           rounded-2xl object-cover
                                           shadow-lg sm:h-56 lg:h-64"
                                >

                            </div>


                            <!-- UPLOAD PLACEHOLDER -->

                            <div
                                id="uploadPlaceholder"
                                class="hidden"
                            >

                                <div
                                    class="mx-auto mb-5 flex h-20 w-20
                                           items-center justify-center
                                           rounded-full bg-primary/10"
                                >

                                    <i class="fa-solid fa-image text-4xl text-primary"></i>

                                </div>

                                <h3 class="text-lg font-bold text-slate-800">
                                    Upload Thumbnail
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    Klik untuk mengganti gambar
                                </p>

                            </div>

                        <?php else: ?>

                            <!-- EMPTY IMAGE -->

                            <div
                                id="previewContainer"
                                class="hidden"
                            >

                                <img
                                    id="previewImage"
                                    class="h-48 w-full rounded-2xl
                                           object-cover shadow-lg
                                           sm:h-56 lg:h-64"
                                    alt="Preview thumbnail"
                                >

                            </div>


                            <div id="uploadPlaceholder">

                                <div
                                    class="mx-auto mb-5 flex h-20 w-20
                                           items-center justify-center
                                           rounded-full bg-primary/10"
                                >

                                    <i class="fa-solid fa-image text-4xl text-primary"></i>

                                </div>

                                <h3 class="text-lg font-bold text-slate-800">
                                    Upload Thumbnail
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    Drag & Drop atau Klik untuk memilih gambar
                                </p>

                                <p class="mt-3 text-xs text-slate-400">
                                    PNG • JPG • WEBP
                                    <br>
                                    Maksimal 2 MB
                                </p>

                            </div>

                        <?php endif; ?>

                    </div>

                </label>


                <input
                    type="file"
                    name="thumbnail"
                    id="thumbnail"
                    accept="image/*"
                    class="hidden"
                >


                <button
                    type="button"
                    id="removeImage"
                    class="mt-4 hidden w-full rounded-2xl
                           bg-red-500 py-3 text-sm font-semibold
                           text-white transition hover:bg-red-600"
                >

                    <i class="fa-solid fa-trash mr-2"></i>

                    Hapus Gambar

                </button>

            </div>

        </div>


        <!-- =================================================
             RIGHT : ARTICLE INFORMATION
        ================================================== -->

        <div class="min-w-0 lg:col-span-2">

            <div
                class="glass-card w-full rounded-3xl
                       p-5 sm:p-6 lg:p-8"
            >

                <h2 class="mb-6 text-xl sm:text-2xl font-bold text-slate-800">
                    Informasi Artikel
                </h2>


                <div class="space-y-6">


                    <!-- TITLE -->

                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Judul Artikel
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="<?= htmlspecialchars($article['judul']); ?>"
                            required
                            class="w-full rounded-2xl border border-slate-200
                                   bg-white p-4 text-sm sm:text-base
                                   outline-none transition
                                   focus:border-primary
                                   focus:ring-2 focus:ring-primary/20"
                        >

                    </div>


                    <!-- SLUG -->

                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Slug
                        </label>

                        <input
                            type="text"
                            id="slug"
                            name="slug"
                            value="<?= htmlspecialchars($article['slug']); ?>"
                            readonly
                            class="w-full rounded-2xl border border-slate-200
                                   bg-slate-100 p-4 text-sm text-slate-500"
                        >

                    </div>


                    <!-- CATEGORY + STATUS -->

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        <div>

                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Kategori
                            </label>

                            <select
                                name="category"
                                class="w-full rounded-2xl border border-slate-200
                                       bg-white p-4 text-sm sm:text-base
                                       outline-none transition
                                       focus:border-primary
                                       focus:ring-2 focus:ring-primary/20"
                            >

                                <?php foreach ($categories as $category): ?>

                                    <option
                                        value="<?= (int) $category['id']; ?>"
                                        <?= $article['category_id'] == $category['id'] ? 'selected' : ''; ?>
                                    >

                                        <?= htmlspecialchars($category['nama']); ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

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
                                    <?= $article['status'] === 'publish' ? 'selected' : ''; ?>
                                >
                                    Publish
                                </option>

                                <option
                                    value="draft"
                                    <?= $article['status'] === 'draft' ? 'selected' : ''; ?>
                                >
                                    Draft
                                </option>

                            </select>

                        </div>

                    </div>


                    <!-- AUTHOR + TAGS -->

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        <div>

                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Author
                            </label>

                            <input
                                type="text"
                                name="author"
                                value="<?= htmlspecialchars($article['author']); ?>"
                                class="w-full rounded-2xl border border-slate-200
                                       bg-white p-4 text-sm sm:text-base
                                       outline-none transition
                                       focus:border-primary
                                       focus:ring-2 focus:ring-primary/20"
                            >

                        </div>


                        <div>

                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Tags
                            </label>

                            <input
                                type="text"
                                name="tags"
                                value="<?= htmlspecialchars($article['tags']); ?>"
                                placeholder="PHP, Laravel, MySQL"
                                class="w-full rounded-2xl border border-slate-200
                                       bg-white p-4 text-sm sm:text-base
                                       outline-none transition
                                       focus:border-primary
                                       focus:ring-2 focus:ring-primary/20"
                            >

                        </div>

                    </div>


                    <!-- SEO -->

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        <div>

                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                SEO Title
                            </label>

                            <input
                                type="text"
                                name="seo_title"
                                value="<?= htmlspecialchars($article['seo_title']); ?>"
                                class="w-full rounded-2xl border border-slate-200
                                       bg-white p-4 text-sm sm:text-base
                                       outline-none transition
                                       focus:border-primary
                                       focus:ring-2 focus:ring-primary/20"
                            >

                        </div>


                        <div>

                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                SEO Description
                            </label>

                            <textarea
                                rows="3"
                                name="seo_description"
                                class="w-full resize-none rounded-2xl
                                       border border-slate-200 bg-white
                                       p-4 text-sm sm:text-base
                                       outline-none transition
                                       focus:border-primary
                                       focus:ring-2 focus:ring-primary/20"
                            ><?= htmlspecialchars($article['seo_description']); ?></textarea>

                        </div>

                    </div>


                    <!-- =================================================
                         ARTICLE EDITOR
                    ================================================== -->

                    <div class="w-full min-w-0">

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Isi Artikel
                        </label>


                        <div
                            class="w-full overflow-hidden rounded-2xl
                                   border border-slate-200 bg-white"
                        >

                            <div
                                id="articleEditor"
                                class="min-h-[400px] w-full
                                       text-sm text-slate-700 sm:text-base"
                            ></div>


                            <textarea
                                name="content"
                                id="articleContent"
                                class="hidden"
                            ><?= htmlspecialchars(
                                $article['content'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?></textarea>

                        </div>


                        <p class="mt-2 text-xs leading-relaxed text-slate-400">

                            Gunakan toolbar untuk membuat heading,
                            paragraf, list, link, kode, dan format lainnya.

                        </p>

                    </div>


                    <!-- UPDATE BUTTON -->

                    <button
                        type="submit"
                        class="flex w-full items-center justify-center
                               rounded-2xl bg-primary py-4
                               text-sm font-semibold text-white
                               shadow-lg shadow-primary/20
                               transition hover:bg-primary-700
                               active:scale-[0.99]"
                    >

                        <i class="fa-solid fa-pen-to-square mr-2"></i>

                        Update Artikel

                    </button>

                </div>

            </div>

        </div>

    </form>

</main>


<!-- =====================================================
     ALERT ERROR
====================================================== -->

<?php if (isset($_SESSION['error'])): ?>

<script>

document.addEventListener("DOMContentLoaded", function () {

    Swal.fire({

        icon: "error",

        title: "Oops...",

        text: <?= json_encode($_SESSION['error']); ?>,

        confirmButtonColor: "#EF4444"

    });

});

</script>

<?php unset($_SESSION['error']); ?>

<?php endif; ?>


<!-- =====================================================
     ALERT SUCCESS
====================================================== -->

<?php if (isset($_SESSION['success'])): ?>

<script>

document.addEventListener("DOMContentLoaded", function () {

    Swal.fire({

        icon: "success",

        title: "Berhasil",

        text: <?= json_encode($_SESSION['success']); ?>,

        confirmButtonColor: "#2563EB"

    });

});

</script>

<?php unset($_SESSION['success']); ?>

<?php endif; ?>


<?php include "../layouts/footer.php"; ?>