<?php

    require_once "../../includes/auth.php";
    require_once "../../includes/database.php";

    include "../layouts/header.php";
    include "../layouts/sidebar.php";
    include "../layouts/navbar.php";

    /*
    |--------------------------------------------------------------------------
    | Filter
    |--------------------------------------------------------------------------
    */

    $where  = [];
    $params = [];

    if (!empty($_GET['search'])) {

        $where[] = "articles.judul LIKE ?";
        $params[] = "%" . trim($_GET['search']) . "%";

    }

    if (!empty($_GET['status'])) {

        $where[] = "articles.status = ?";
        $params[] = $_GET['status'];

    }

    if (!empty($_GET['category'])) {

        $where[] = "articles.category_id = ?";
        $params[] = $_GET['category'];

    }

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */

    $perPage = 10;

    $page = isset($_GET['page'])
        ? max(1, (int)$_GET['page'])
        : 1;

    $offset = ($page - 1) * $perPage;

    /*
    |--------------------------------------------------------------------------
    | Total Data
    |--------------------------------------------------------------------------
    */

    $countSql = "
    SELECT COUNT(*)
    FROM articles
    ";

    if (!empty($where)) {

        $countSql .= " WHERE " . implode(" AND ", $where);

    }

    $stmt = $pdo->prepare($countSql);

    $stmt->execute($params);

    $totalRows = $stmt->fetchColumn();

    $totalPages = ceil($totalRows / $perPage);

    /*
    |--------------------------------------------------------------------------
    | Query Articles
    |--------------------------------------------------------------------------
    */

    $sql = "
    SELECT
    articles.*,
    blog_categories.nama AS kategori
    FROM articles
    LEFT JOIN blog_categories
    ON blog_categories.id = articles.category_id
    ";

    if (!empty($where)) {

        $sql .= " WHERE " . implode(" AND ", $where);

    }

    $sql .= "
    ORDER BY articles.created_at DESC
    LIMIT $perPage OFFSET $offset
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /*
    |--------------------------------------------------------------------------
    | Kategori Filter
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->query("
    SELECT *
    FROM blog_categories
    ORDER BY nama ASC
    ");

    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php if(isset($_SESSION['success'])): ?>

    <script>

    document.addEventListener("DOMContentLoaded",function(){

    Swal.fire({

    icon:"success",

    title:"Berhasil",

    text:"<?= $_SESSION['success']; ?>",

    confirmButtonColor:"#2563EB"

    });

    });

    </script>

    <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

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


<main class="mt-20 lg:ml-72 p-5 lg:p-8">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-8">

        <div>

            <h1 class="text-4xl font-black text-slate-800">

                Articles

            </h1>

            <p class="text-slate-500 mt-2">

                Kelola seluruh artikel website Anda.

            </p>

        </div>

        <a
            href="<?= BASE_URL ?>admin/articles/create.php"
            class="inline-flex items-center justify-center gap-3 rounded-2xl bg-primary px-6 py-4 text-white font-semibold shadow-lg hover:scale-105 transition">

            <i class="fa-solid fa-plus"></i>

            Tambah Artikel

        </a>

    </div>

    <!-- SEARCH -->

    <form method="GET" class="glass-card rounded-3xl p-6 mt-8">

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-end">

            <div class="xl:col-span-4">

                <label class="block text-sm font-semibold mb-2">
                    Cari Artikel
                </label>

                <input
                    type="text"
                    name="search"
                    value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                    placeholder="Cari judul artikel..."
                    class="w-full h-14 rounded-2xl border border-slate-300 px-5 focus:ring-2 focus:ring-primary focus:outline-none">

            </div>

            <div class="xl:col-span-3">

                <label class="block text-sm font-semibold mb-2">
                    Status
                </label>

                <select
                    name="status"
                    class="w-full h-14 rounded-2xl border border-slate-300 px-5">

                    <option value="">Semua Status</option>

                    <option value="publish"
                        <?= ($_GET['status'] ?? '')=='publish'?'selected':''; ?>>
                        Publish
                    </option>

                    <option value="draft"
                        <?= ($_GET['status'] ?? '')=='draft'?'selected':''; ?>>
                        Draft
                    </option>

                </select>

            </div>

            <div class="xl:col-span-3">

                <label class="block text-sm font-semibold mb-2">
                    Kategori
                </label>

                <select
                    name="category"
                    class="w-full h-14 rounded-2xl border border-slate-300 px-5">

                    <option value="">Semua Kategori</option>

                    <?php foreach($categories as $category): ?>

                        <option
                            value="<?= $category['id']; ?>"
                            <?= ($_GET['category'] ?? '')==$category['id']?'selected':''; ?>>

                            <?= htmlspecialchars($category['nama']); ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="xl:col-span-2 flex gap-3">

                <button
                    class="flex-1 h-14 rounded-2xl bg-primary text-white font-semibold">

                    <i class="fa-solid fa-search mr-2"></i>

                    Cari

                </button>

                <?php if(!empty($_GET)): ?>

                <a
                    href="<?= BASE_URL ?>admin/articles/"
                    class="h-14 px-5 rounded-2xl border border-slate-300 flex items-center justify-center hover:bg-slate-100">

                    Reset

                </a>

                <?php endif; ?>

            </div>

        </div>

    </form>

    <!-- TABLE -->

    <div class="glass-card rounded-3xl overflow-hidden mt-8">

        <div class="overflow-x-auto">

            <table class="min-w-full">

                <thead class="bg-slate-100">

                    <tr>

                        <th class="p-5 text-left">No</th>

                        <th class="text-left">Thumbnail</th>

                        <th class="text-left">Judul</th>

                        <th class="text-left">Kategori</th>

                        <th class="text-left">Author</th>

                        <th class="text-left">Views</th>

                        <th class="text-left">Status</th>

                        <th class="text-left">Tanggal</th>

                        <th class="text-center">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php if(count($articles)>0): ?>

                <?php $no = $offset + 1; ?>

                <?php foreach($articles as $article): ?>

                <tr class="border-b border-slate-100 hover:bg-slate-50">

                    <td class="p-5">

                        <?= $no++; ?>

                    </td>

                    <td class="p-5">

                        <?php

                        $thumb="../../uploads/articles/thumbnail/".$article['thumbnail'];

                        if(
                            !empty($article['thumbnail']) &&
                            file_exists($thumb)
                        ):

                        ?>

                        <img
                        src="<?= BASE_URL ?>uploads/articles/thumbnail/<?= htmlspecialchars($article['thumbnail']); ?>"
                        class="w-24 h-16 rounded-xl object-cover">

                        <?php else: ?>

                        <img
                        src="<?= BASE_URL ?>assets/img/no-image.png"
                        class="w-24 h-16 rounded-xl object-cover">

                        <?php endif; ?>

                    </td>

                    <td class="font-semibold">

                        <?= htmlspecialchars($article['judul']); ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($article['kategori']); ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($article['author']); ?>

                    </td>

                    <td>

                        <?= number_format($article['views']); ?>

                    </td>

                    <td>

                        <?php if($article['status']=="publish"): ?>

                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-600 text-sm">

                            Publish

                        </span>

                        <?php else: ?>

                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-600 text-sm">

                            Draft

                        </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <?= date("d M Y",strtotime($article['created_at'])); ?>

                    </td>

                    <td>

                        <div class="flex justify-center gap-2">
                            <a
                                href="<?= BASE_URL ?>admin/articles/view.php?id=<?= $article['id']; ?>"
                                class="w-10 h-10 rounded-xl bg-cyan-100 text-cyan-600 flex items-center justify-center hover:bg-cyan-500 hover:text-white transition">

                                    <i class="fa-solid fa-eye"></i>

                                </a>

                                <a
                                href="<?= BASE_URL ?>admin/articles/edit.php?id=<?= $article['id']; ?>"
                                class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center hover:bg-amber-500 hover:text-white transition">

                                    <i class="fa-solid fa-pen"></i>

                                </a>

                                <a
                                href="<?= BASE_URL ?>admin/articles/delete.php?id=<?= $article['id']; ?>"
                                class="btn-delete w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-500 hover:text-white transition"
                                data-title="<?= htmlspecialchars($article['judul']); ?>">

                                    <i class="fa-solid fa-trash"></i>

                                </a>

                        </div>

                    </td>

                </tr>

                <?php endforeach; ?>

                <?php else: ?>

                <tr>

                    <td colspan="9" class="py-20 text-center">

                        <img
                        src="<?= BASE_URL ?>assets/img/no-data.svg"
                        class="w-40 mx-auto mb-6"
                        onerror="this.style.display='none'">

                        <h3 class="text-2xl font-bold text-slate-700">

                            Belum Ada Artikel

                        </h3>

                        <p class="text-slate-500 mt-2">

                            Silakan tambahkan artikel pertama Anda.

                        </p>

                        <a
                        href="<?= BASE_URL ?>admin/articles/create.php"
                        class="inline-flex items-center gap-2 mt-6 rounded-2xl bg-primary px-6 py-3 text-white hover:bg-primary-700 transition">

                            <i class="fa-solid fa-plus"></i>

                            Tambah Artikel

                        </a>

                    </td>

                </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- PAGINATION -->

    <?php if($totalPages > 1): ?>

    <div class="flex justify-center items-center gap-2 mt-8 flex-wrap">

        <?php if($page > 1): ?>

        <a
        href="?<?= http_build_query(array_merge($_GET,['page'=>$page-1])) ?>"
        class="w-11 h-11 rounded-xl border border-slate-300 flex items-center justify-center hover:bg-slate-100">

            <i class="fa-solid fa-angle-left"></i>

        </a>

        <?php endif; ?>

        <?php for($i=1;$i<=$totalPages;$i++): ?>

        <a
        href="?<?= http_build_query(array_merge($_GET,['page'=>$i])) ?>"
        class="w-11 h-11 rounded-xl flex items-center justify-center font-semibold transition
        <?= $page==$i
        ? 'bg-primary text-white'
        : 'border border-slate-300 hover:bg-slate-100'; ?>">

            <?= $i; ?>

        </a>

        <?php endfor; ?>

        <?php if($page < $totalPages): ?>

        <a
        href="?<?= http_build_query(array_merge($_GET,['page'=>$page+1])) ?>"
        class="w-11 h-11 rounded-xl border border-slate-300 flex items-center justify-center hover:bg-slate-100">

            <i class="fa-solid fa-angle-right"></i>

        </a>

        <?php endif; ?>

    </div>

    <?php endif; ?>

</main>

<?php include "../layouts/footer.php"; ?>