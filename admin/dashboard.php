<?php
session_start();

if (!isset($_SESSION['admin_login'])) {
    header("Location: index.php");
    exit;
}

require_once "../includes/database.php";

/*
|--------------------------------------------------------------------------
| DASHBOARD STATISTICS
|--------------------------------------------------------------------------
*/

$projectCount = 0;
$articleCount = 0;
$messageCount = 0;
$unreadMessageCount = 0;

/*
|--------------------------------------------------------------------------
| PROJECTS
|--------------------------------------------------------------------------
*/

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM projects");
    $projectCount = (int) $stmt->fetchColumn();
} catch (PDOException $e) {
    $projectCount = 0;
}


/*
|--------------------------------------------------------------------------
| ARTICLES
|--------------------------------------------------------------------------
*/

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM articles");
    $articleCount = (int) $stmt->fetchColumn();
} catch (PDOException $e) {
    $articleCount = 0;
}


/*
|--------------------------------------------------------------------------
| MESSAGES
|--------------------------------------------------------------------------
*/

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM messages");
    $messageCount = (int) $stmt->fetchColumn();
} catch (PDOException $e) {
    $messageCount = 0;
}


/*
|--------------------------------------------------------------------------
| UNREAD MESSAGES
|--------------------------------------------------------------------------
|
| Jangan dibuat dulu berdasarkan kolom tertentu karena struktur
| messages yang sedang dipakai harus mengikuti database kamu.
|
*/

$unreadMessageCount = $messageCount;


include "layouts/header.php";
include "layouts/sidebar.php";
include "layouts/navbar.php";
?>


<main class="mt-20 p-5 lg:ml-72 lg:p-8">

    <!-- =====================================================
         WELCOME
    ====================================================== -->

    <div>

        <h2 class="text-3xl font-black text-slate-800 lg:text-4xl">
            Welcome Back,
            <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?>
            👋
        </h2>

        <p class="mt-2 text-slate-500">
            Kelola seluruh website portfolio Anda melalui dashboard ini.
        </p>

    </div>


    <!-- =====================================================
         STATISTICS
    ====================================================== -->

    <div
        class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3"
    >


        <!-- PROJECTS -->

        <div
            class="glass-card rounded-3xl p-6 transition duration-300 hover:-translate-y-1"
        >

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Projects
                    </p>

                    <h2
                        class="counter mt-2 text-4xl font-black text-slate-800"
                        data-target="<?= $projectCount ?>"
                    >
                        0
                    </h2>

                    <p class="mt-2 text-sm text-blue-500">
                        <i class="fa-solid fa-layer-group"></i>
                        Portfolio Projects
                    </p>

                </div>


                <div
                    class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-100"
                >

                    <i
                        class="fa-solid fa-layer-group text-3xl text-blue-600"
                    ></i>

                </div>

            </div>

        </div>


        <!-- ARTICLES -->

        <div
            class="glass-card rounded-3xl p-6 transition duration-300 hover:-translate-y-1"
        >

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Articles
                    </p>

                    <h2
                        class="counter mt-2 text-4xl font-black text-slate-800"
                        data-target="<?= $articleCount ?>"
                    >
                        0
                    </h2>

                    <p class="mt-2 text-sm text-cyan-500">
                        <i class="fa-solid fa-newspaper"></i>
                        Published Articles
                    </p>

                </div>


                <div
                    class="flex h-16 w-16 items-center justify-center rounded-2xl bg-cyan-100"
                >

                    <i
                        class="fa-solid fa-newspaper text-3xl text-cyan-500"
                    ></i>

                </div>

            </div>

        </div>


        <!-- MESSAGES -->

        <div
            class="glass-card rounded-3xl p-6 transition duration-300 hover:-translate-y-1"
        >

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Messages
                    </p>

                    <h2
                        class="counter mt-2 text-4xl font-black text-slate-800"
                        data-target="<?= $messageCount ?>"
                    >
                        0
                    </h2>

                    <p class="mt-2 text-sm text-red-500">
                        <i class="fa-solid fa-envelope"></i>

                        <?= $messageCount > 0
                            ? $messageCount . ' Messages'
                            : 'No Messages'
                        ?>
                    </p>

                </div>


                <div
                    class="flex h-16 w-16 items-center justify-center rounded-2xl bg-red-100"
                >

                    <i
                        class="fa-solid fa-envelope text-3xl text-red-500"
                    ></i>

                </div>

            </div>

        </div>

    </div>


    <!-- =====================================================
         QUICK INFO
    ====================================================== -->

    <div
        class="mt-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"
    >

        <div class="flex items-center gap-3">

            <div
                class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100"
            >
                <i class="fa-solid fa-circle-info text-blue-600"></i>
            </div>

            <div>

                <h3 class="font-bold text-slate-800">
                    Portfolio Overview
                </h3>

                <p class="text-sm text-slate-500">
                    Data pada dashboard diambil langsung dari database.
                </p>

            </div>

        </div>

    </div>


</main>


<?php include "layouts/footer.php"; ?>