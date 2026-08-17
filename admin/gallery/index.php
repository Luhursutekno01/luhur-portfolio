<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

include "../layouts/header.php";
include "../layouts/sidebar.php";
include "../layouts/navbar.php";


/*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

$search = trim($_GET['search'] ?? '');

$category = trim($_GET['category'] ?? '');


/*
|--------------------------------------------------------------------------
| PAGINATION
|--------------------------------------------------------------------------
*/

$perPage = 12;

$page = isset($_GET['page'])
    ? max(1, (int) $_GET['page'])
    : 1;

$offset = ($page - 1) * $perPage;


/*
|--------------------------------------------------------------------------
| WHERE
|--------------------------------------------------------------------------
*/

$where = [];

$params = [];


if ($search !== '') {

    $where[] = "(
        gallery.judul LIKE ?
        OR gallery.kategori LIKE ?
    )";

    $searchValue = "%{$search}%";

    $params[] = $searchValue;
    $params[] = $searchValue;

}


if ($category !== '') {

    $where[] = "gallery.kategori = ?";

    $params[] = $category;

}


/*
|--------------------------------------------------------------------------
| WHERE SQL
|--------------------------------------------------------------------------
*/

$whereSql = '';

if (!empty($where)) {

    $whereSql = "WHERE " . implode(" AND ", $where);

}


/*
|--------------------------------------------------------------------------
| TOTAL DATA
|--------------------------------------------------------------------------
*/

$countSql = "
    SELECT COUNT(*)
    FROM gallery
    $whereSql
";

$countStmt = $pdo->prepare($countSql);

$countStmt->execute($params);

$totalRows = (int) $countStmt->fetchColumn();

$totalPages = $totalRows > 0
    ? (int) ceil($totalRows / $perPage)
    : 1;


/*
|--------------------------------------------------------------------------
| DATA GALLERY
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT
        gallery.*
    FROM gallery
    $whereSql
    ORDER BY gallery.created_at DESC
    LIMIT $perPage OFFSET $offset
";

$stmt = $pdo->prepare($sql);

$stmt->execute($params);

$galleries = $stmt->fetchAll(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| CATEGORY LIST
|--------------------------------------------------------------------------
*/

$categoryStmt = $pdo->query("
    SELECT DISTINCT kategori
    FROM gallery
    WHERE kategori IS NOT NULL
    AND kategori != ''
    ORDER BY kategori ASC
");

$categories = $categoryStmt->fetchAll(PDO::FETCH_COLUMN);


/*
|--------------------------------------------------------------------------
| HELPER IMAGE
|--------------------------------------------------------------------------
*/

function galleryImageExists($filename)
{
    if (empty($filename)) {
        return false;
    }

    $path = "../../uploads/gallery/" . $filename;

    return file_exists($path);
}

?>


<!-- =========================================================
     SUCCESS ALERT
========================================================== -->

<?php if (isset($_SESSION['success'])): ?>

<script>

document.addEventListener("DOMContentLoaded", function () {

    Swal.fire({

        icon: "success",

        title: "Berhasil",

        text: <?= json_encode($_SESSION['success']) ?>,

        confirmButtonColor: "#2563EB",

        timer: 2500,

        showConfirmButton: false

    });

});

</script>

<?php unset($_SESSION['success']); ?>

<?php endif; ?>


<!-- =========================================================
     ERROR ALERT
========================================================== -->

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


<!-- =========================================================
     MAIN
========================================================== -->

<main class="mt-20 lg:ml-72 p-5 lg:p-8">


    <!-- =====================================================
         HEADER
    ====================================================== -->

    <div
        class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-8"
    >

        <div>

            <h1 class="text-4xl font-black text-slate-800">

                Gallery

            </h1>

            <p class="text-slate-500 mt-2">

                Kelola gambar dan dokumentasi portfolio Anda.

            </p>

        </div>


        <a
            href="<?= BASE_URL ?>admin/gallery/gallery_add.php"
            class="inline-flex items-center justify-center gap-3 rounded-2xl bg-primary px-6 py-4 text-white font-semibold shadow-lg hover:scale-105 transition"
        >

            <i class="fa-solid fa-plus"></i>

            Tambah Gallery

        </a>

    </div>


    <!-- =====================================================
         SEARCH & FILTER
    ====================================================== -->

    <form
        method="GET"
        class="glass-card rounded-3xl p-6 mb-8"
    >

        <div
            class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end"
        >


            <!-- SEARCH -->

            <div class="md:col-span-6">

                <label
                    class="block text-sm font-semibold mb-2"
                >

                    Cari Gallery

                </label>

                <input
                    type="text"
                    name="search"
                    value="<?= htmlspecialchars($search) ?>"
                    placeholder="Cari judul atau kategori..."
                    class="w-full rounded-2xl border border-slate-300 px-5 py-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

            </div>


            <!-- CATEGORY -->

            <div class="md:col-span-4">

                <label
                    class="block text-sm font-semibold mb-2"
                >

                    Kategori

                </label>

                <select
                    name="category"
                    class="w-full rounded-2xl border border-slate-300 px-5 py-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

                    <option value="">

                        Semua Kategori

                    </option>


                    <?php foreach ($categories as $item): ?>

                        <option
                            value="<?= htmlspecialchars($item) ?>"
                            <?= $category === $item ? 'selected' : '' ?>
                        >

                            <?= htmlspecialchars($item) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- BUTTON -->

            <div
                class="md:col-span-2 flex gap-3"
            >

                <button
                    type="submit"
                    class="flex-1 h-[58px] rounded-2xl bg-primary text-white font-semibold hover:bg-primary-700 transition"
                >

                    <i class="fa-solid fa-search"></i>

                    <span class="hidden xl:inline ml-2">

                        Cari

                    </span>

                </button>


                <?php if ($search !== '' || $category !== ''): ?>

                    <a
                        href="<?= BASE_URL ?>admin/gallery/"
                        class="h-[58px] px-5 rounded-2xl border border-slate-300 flex items-center justify-center hover:bg-slate-100 transition"
                        title="Reset filter"
                    >

                        <i class="fa-solid fa-rotate-left"></i>

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </form>


    <!-- =====================================================
         GALLERY GRID
    ====================================================== -->

    <?php if (count($galleries) > 0): ?>

        <div
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"
        >


            <?php foreach ($galleries as $gallery): ?>

                <?php

                $imageUrl =
                    BASE_URL .
                    "uploads/gallery/" .
                    rawurlencode($gallery['gambar']);

                ?>


                <article
                    class="glass-card rounded-3xl overflow-hidden group"
                >


                    <!-- IMAGE -->

                    <div
                        class="relative aspect-[4/3] bg-slate-100 overflow-hidden"
                    >

                        <?php if (galleryImageExists($gallery['gambar'])): ?>

                            <img
                                src="<?= htmlspecialchars($imageUrl) ?>"
                                alt="<?= htmlspecialchars($gallery['judul'] ?? 'Gallery') ?>"
                                class="w-full h-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                            >

                        <?php else: ?>

                            <div
                                class="w-full h-full flex flex-col items-center justify-center text-slate-400"
                            >

                                <i
                                    class="fa-regular fa-image text-4xl mb-3"
                                ></i>

                                <span class="text-sm">

                                    Gambar tidak ditemukan

                                </span>

                            </div>

                        <?php endif; ?>


                        <!-- CATEGORY BADGE -->

                        <?php if (!empty($gallery['kategori'])): ?>

                            <div
                                class="absolute top-4 left-4"
                            >

                                <span
                                    class="inline-flex items-center rounded-full bg-white/90 backdrop-blur px-3 py-1.5 text-xs font-semibold text-slate-700 shadow"
                                >

                                    <?= htmlspecialchars($gallery['kategori']) ?>

                                </span>

                            </div>

                        <?php endif; ?>


                    </div>


                    <!-- CONTENT -->

                    <div class="p-5">


                        <h2
                            class="font-bold text-lg text-slate-800 truncate"
                            title="<?= htmlspecialchars($gallery['judul'] ?? '') ?>"
                        >

                            <?= htmlspecialchars(
                                $gallery['judul'] ?: 'Tanpa Judul'
                            ) ?>

                        </h2>


                        <p class="text-sm text-slate-500 mt-2">

                            <?= date(
                                'd M Y',
                                strtotime($gallery['created_at'])
                            ) ?>

                        </p>


                        <!-- ACTION -->

                        <div
                            class="flex gap-2 mt-5"
                        >


                            <a
                                href="<?= BASE_URL ?>admin/gallery/gallery_edit.php?id=<?= (int) $gallery['id'] ?>"
                                class="flex-1 h-11 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center gap-2 hover:bg-amber-500 hover:text-white transition"
                            >

                                <i class="fa-solid fa-pen"></i>

                                Edit

                            </a>


                            <a
                                href="<?= BASE_URL ?>admin/gallery/gallery_delete.php?id=<?= (int) $gallery['id'] ?>"
                                class="btn-delete w-11 h-11 rounded-xl bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-500 hover:text-white transition"
                                data-title="<?= htmlspecialchars($gallery['judul'] ?: 'Gallery') ?>"
                            >

                                <i class="fa-solid fa-trash"></i>

                            </a>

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
            class="glass-card rounded-3xl p-12 text-center"
        >

            <div
                class="w-20 h-20 mx-auto rounded-2xl bg-blue-50 text-primary flex items-center justify-center"
            >

                <i
                    class="fa-regular fa-images text-3xl"
                ></i>

            </div>


            <h2
                class="text-2xl font-bold text-slate-800 mt-6"
            >

                Belum Ada Gallery

            </h2>


            <p
                class="text-slate-500 mt-2 max-w-md mx-auto"
            >

                Belum ada gambar yang tersimpan di gallery.
                Silakan tambahkan gambar pertama Anda.

            </p>


            <a
                href="<?= BASE_URL ?>admin/gallery/gallery_add.php"
                class="inline-flex items-center gap-2 mt-6 rounded-2xl bg-primary px-6 py-3 text-white font-semibold hover:bg-primary-700 transition"
            >

                <i class="fa-solid fa-plus"></i>

                Tambah Gallery

            </a>

        </div>


    <?php endif; ?>


    <!-- =====================================================
         PAGINATION
    ====================================================== -->

    <?php if ($totalPages > 1): ?>

        <div
            class="flex flex-wrap justify-center items-center gap-2 mt-8"
        >


            <?php if ($page > 1): ?>

                <a
                    href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>"
                    class="w-11 h-11 rounded-xl border border-slate-300 flex items-center justify-center hover:bg-slate-100 transition"
                >

                    <i class="fa-solid fa-chevron-left"></i>

                </a>

            <?php endif; ?>


            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <?php if (
                    $i === 1 ||
                    $i === $totalPages ||
                    abs($i - $page) <= 2
                ): ?>

                    <a
                        href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>"
                        class="w-11 h-11 rounded-xl flex items-center justify-center font-semibold transition
                        <?= $i === $page
                            ? 'bg-primary text-white'
                            : 'border border-slate-300 hover:bg-slate-100'
                        ?>"
                    >

                        <?= $i ?>

                    </a>

                <?php elseif (
                    $i === 2 && $page > 4
                ): ?>

                    <span class="px-2 text-slate-400">

                        ...

                    </span>

                <?php elseif (
                    $i === $totalPages - 1 &&
                    $page < $totalPages - 3
                ): ?>

                    <span class="px-2 text-slate-400">

                        ...

                    </span>

                <?php endif; ?>

            <?php endfor; ?>


            <?php if ($page < $totalPages): ?>

                <a
                    href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>"
                    class="w-11 h-11 rounded-xl border border-slate-300 flex items-center justify-center hover:bg-slate-100 transition"
                >

                    <i class="fa-solid fa-chevron-right"></i>

                </a>

            <?php endif; ?>


        </div>

    <?php endif; ?>


</main>


<?php include "../layouts/footer.php"; ?>