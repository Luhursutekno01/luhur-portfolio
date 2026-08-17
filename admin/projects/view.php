<?php

    require_once "../../includes/auth.php";
    require_once "../../includes/database.php";

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($id <= 0) {

        header("Location: " . BASE_URL . "admin/projects/");
        exit;

    }

    $sql = "
    SELECT
    projects.*,
    project_categories.nama AS kategori
    FROM projects
    LEFT JOIN project_categories
    ON project_categories.id = projects.category_id
    WHERE projects.id = ?
    LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$id]);

    $project = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$project) {

        $_SESSION['error'] = "Project tidak ditemukan.";

        header("Location: index.php");
        exit;

    }

    include "../layouts/header.php";
    include "../layouts/sidebar.php";
    include "../layouts/navbar.php";

?>

<main class="mt-20 lg:ml-72 p-5 lg:p-8">

    <div class="flex flex-col lg:flex-row justify-between gap-5 mb-8">

        <div>

            <h1 class="text-4xl font-black text-slate-800">

            Detail Project

            </h1>

            <p class="text-slate-500 mt-2">

            Informasi lengkap project portfolio.

            </p>

        </div>

        <div class="flex gap-3">

            <a
            href="<?= BASE_URL ?>admin/projects/"
            class="px-6 py-3 rounded-2xl border border-slate-300 hover:bg-slate-100">

                <i class="fa-solid fa-arrow-left mr-2"></i>

            Kembali

            </a>

            <a
            href="<?= BASE_URL ?>admin/projects/edit.php?id=<?= $project['id']; ?>"
            class="px-6 py-3 rounded-2xl bg-primary text-white hover:bg-primary-700">

            <i class="fa-solid fa-pen mr-2"></i>

            Edit

            </a>

        </div>

    </div>

    <div class="grid lg:grid-cols-3 gap-8">

        <div>

            <div class="glass-card rounded-3xl p-6">

                <?php if(!empty($project['thumbnail'])): ?>

                <img
                src="<?= BASE_URL ?>uploads/projects/thumbnail/<?= $project['thumbnail']; ?>"
                class="w-full h-72 object-cover rounded-2xl">

                <?php else: ?>

                <img
                src="<?= BASE_URL ?>assets/img/no-image.png"
                class="w-full h-72 object-cover rounded-2xl">

                <?php endif; ?>

            </div>

        </div>

        <div class="lg:col-span-2">

            <div class="glass-card rounded-3xl p-8">

                <div class="grid md:grid-cols-2 gap-6">

                    <div>

                        <p class="text-slate-500 text-sm">

                        Judul

                        </p>

                        <h2 class="font-bold text-xl">

                        <?= htmlspecialchars($project['judul']); ?>

                        </h2>

                    </div>

                    <div>

                        <p class="text-slate-500 text-sm">

                        Slug

                        </p>

                        <p>

                        <?= htmlspecialchars($project['slug']); ?>

                        </p>

                    </div>

                    <div>

                        <p class="text-slate-500 text-sm">

                        Kategori

                        </p>

                        <p>

                        <?= htmlspecialchars($project['kategori']); ?>

                        </p>

                    </div>

                    <div>

                        <p class="text-slate-500 text-sm">

                        Status

                        </p>

                        <span class="px-3 py-1 rounded-full <?= $project['status']=="publish" ? "bg-emerald-100 text-emerald-600" : "bg-amber-100 text-amber-600"; ?>">

                        <?= ucfirst($project['status']); ?>

                        </span>

                    </div>

                    <div>

                        <p class="text-slate-500 text-sm">

                        Teknologi

                        </p>

                        <p>

                        <?= htmlspecialchars($project['teknologi']); ?>

                        </p>

                    </div>

                    <div>

                        <p class="text-slate-500 text-sm">

                        Github

                        </p>

                        <a
                        href="<?= htmlspecialchars($project['github']); ?>"
                        target="_blank"
                        class="text-primary hover:underline">

                        <?= htmlspecialchars($project['github']); ?>

                        </a>

                    </div>

                    <div>

                        <p class="text-slate-500 text-sm">

                        Demo

                        </p>

                        <a
                        href="<?= htmlspecialchars($project['demo']); ?>"
                        target="_blank"
                        class="text-primary hover:underline">

                        <?= htmlspecialchars($project['demo']); ?>

                        </a>

                    </div>

                    <div>

                        <p class="text-slate-500 text-sm">

                        Dibuat

                        </p>

                        <p>

                        <?= date("d F Y H:i",strtotime($project['created_at'])); ?>

                        </p>

                    </div>

                </div>

                    <hr class="my-8">

                    <h3 class="text-xl font-bold mb-3">

                    Deskripsi Singkat

                    </h3>

                    <p class="text-slate-600 leading-8">

                    <?= nl2br(htmlspecialchars($project['deskripsi_singkat'])); ?>

                    </p>

                    <hr class="my-8">

                    <h3 class="text-xl font-bold mb-3">

                    Deskripsi Lengkap

                    </h3>

                <div class="prose max-w-none">

                    <?= nl2br(htmlspecialchars($project['deskripsi'])); ?>

                </div>

            </div>

        </div>

    </div>

</main>

<?php include "../layouts/footer.php"; ?>