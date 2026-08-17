<?php

require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/config.php';


/*
|--------------------------------------------------------------------------
| SITE SETTING
|--------------------------------------------------------------------------
*/

$settingStmt = $pdo->query("
    SELECT *
    FROM settings
    LIMIT 1
");

$setting = $settingStmt->fetch(PDO::FETCH_ASSOC) ?: [];

$siteName = $setting['site_name'] ?? 'Luhur Sutekno';


/*
|--------------------------------------------------------------------------
| LOGO
|--------------------------------------------------------------------------
*/

$logoFiles = glob(
    __DIR__ . '/uploads/settings/logo/*.{png,jpg,jpeg,webp,gif,svg}',
    GLOB_BRACE
);

$logoUrl = '';

if ($logoFiles !== false && !empty($logoFiles)) {

    $logoFilename = basename($logoFiles[0]);

    $logoUrl =
        BASE_URL .
        'uploads/settings/logo/' .
        rawurlencode($logoFilename);
}


/*
|--------------------------------------------------------------------------
| AMBIL SLUG
|--------------------------------------------------------------------------
*/

$slug = trim($_GET['slug'] ?? '');

if ($slug === '') {
    header('Location: ' . BASE_URL . '#articles');
    exit;
}


/*
|--------------------------------------------------------------------------
| AMBIL ARTIKEL
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        a.*,
        bc.nama AS category_name
    FROM articles a
    LEFT JOIN blog_categories bc
        ON bc.id = a.category_id
    WHERE a.slug = ?
      AND a.status = 'publish'
    LIMIT 1
");

$stmt->execute([$slug]);

$article = $stmt->fetch(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| ARTIKEL TIDAK DITEMUKAN
|--------------------------------------------------------------------------
*/

if (!$article) {
    http_response_code(404);
    ?>

    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1.0"
        >

        <title>Artikel Tidak Ditemukan</title>

        <script src="https://cdn.tailwindcss.com?plugins=typography"></script>

        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        >

        <link
            href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css"
            rel="stylesheet"
        >

        <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    </head>

    <body class="min-h-screen bg-slate-50 flex items-center justify-center p-6">

        <div class="text-center">

            <div class="text-6xl mb-5">
                📄
            </div>

            <h1 class="text-3xl font-black text-slate-900">
                Artikel Tidak Ditemukan
            </h1>

            <p class="mt-3 text-slate-500">
                Artikel yang kamu cari tidak tersedia atau sudah dihapus.
            </p>

            <a
                href="<?= BASE_URL ?>#articles"
                class="inline-flex mt-6 px-6 py-3 rounded-xl
                       bg-blue-600 text-white font-semibold
                       hover:bg-blue-700 transition"
            >
                ← Kembali ke Artikel
            </a>

        </div>

    </body>
    </html>

    <?php
    exit;
}


/*
|--------------------------------------------------------------------------
| TAMBAH VIEW
|--------------------------------------------------------------------------
*/

$updateView = $pdo->prepare("
    UPDATE articles
    SET views = views + 1
    WHERE id = ?
");

$updateView->execute([
    $article['id']
]);


/*
|--------------------------------------------------------------------------
| DATA TAMPILAN
|--------------------------------------------------------------------------
*/

$title = $article['judul'] ?? 'Artikel';

$author = $article['author'] ?? 'Luhur Sutekno';

$category = $article['category_name']
    ?? 'Artikel';

$thumbnail = $article['thumbnail'] ?? '';

$tags = $article['tags'] ?? '';

$content = $article['content'] ?? '';

$createdAt = $article['created_at']
    ?? null;

$seoTitle = !empty($article['seo_title'])
    ? $article['seo_title']
    : $title;

$seoDescription = !empty($article['seo_description'])
    ? $article['seo_description']
    : strip_tags($content);


/*
|--------------------------------------------------------------------------
| THUMBNAIL
|--------------------------------------------------------------------------
*/

$thumbnailUrl = '';

if (!empty($thumbnail)) {

    if (
        filter_var(
            $thumbnail,
            FILTER_VALIDATE_URL
        )
    ) {

        $thumbnailUrl = $thumbnail;

    } else {

        $thumbnail = ltrim(
            $thumbnail,
            '/'
        );

        /*
         * Jika database hanya menyimpan
         * nama file thumbnail.
         */

        if (
            strpos(
                $thumbnail,
                'uploads/'
            ) === 0
        ) {

            $thumbnailUrl =
                BASE_URL . $thumbnail;

        } else {

            $thumbnailUrl =
                BASE_URL
                . 'uploads/articles/thumbnail/'
                . $thumbnail;
        }
    }
}


/*
|--------------------------------------------------------------------------
| FORMAT TANGGAL
|--------------------------------------------------------------------------
*/

$dateFormatted = '';

if (!empty($createdAt)) {

    $timestamp = strtotime($createdAt);

    if ($timestamp !== false) {

        $dateFormatted = date(
            'd M Y',
            $timestamp
        );
    }
}


/*
|--------------------------------------------------------------------------
| TAG
|--------------------------------------------------------------------------
*/

$tagList = [];

if (!empty($tags)) {

    $tagList = array_filter(
        array_map(
            'trim',
            explode(',', $tags)
        )
    );
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <!-- SEO TITLE -->
    <title><?= htmlspecialchars($seoTitle) ?></title>

    <!-- SEO DESCRIPTION -->
    <meta
        name="description"
        content="<?= htmlspecialchars(
            mb_substr(
                strip_tags($seoDescription),
                0,
                160
            )
        ) ?>"
    >

    <!-- GOOGLE INDEX -->
    <meta name="robots" content="index, follow">

    <!-- CANONICAL -->
    <link
        rel="canonical"
        href="<?= BASE_URL ?>article.php?slug=<?= urlencode($article['slug']) ?>"
    >

    <!-- FAVICON -->
    <?php if (!empty($logoUrl)): ?>
        <link
            rel="icon"
            href="<?= htmlspecialchars($logoUrl) ?>"
        >
    <?php endif; ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>

    <script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Poppins', 'sans-serif']
                }
            }
        }
    };
    </script>

    <script type="application/ld+json">
        <?= json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Article',

            'headline' => $title,

            'description' => mb_substr(
                strip_tags($seoDescription),
                0,
                160
            ),

            'author' => [
                '@type' => 'Person',
                'name' => $author
            ],

            'publisher' => [
                '@type' => 'Organization',
                'name' => $siteName
            ],

            'datePublished' => $createdAt,

            'image' => $thumbnailUrl ?: null,

            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => BASE_URL . 'article.php?slug=' . urlencode($article['slug'])
            ]

        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
        </script>

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

</head>


<body class="bg-slate-50 text-slate-800 font-sans">


<!-- =========================================================
     NAVBAR
========================================================= -->

<header class="sticky top-0 z-50 bg-white/90 backdrop-blur-xl border-b border-slate-200">

    <div class="max-w-6xl mx-auto px-5">

        <div class="h-20 flex items-center justify-between">

            <a
                href="<?= BASE_URL ?>"
                class="flex items-center gap-3"
            >

                <?php if (!empty($logoUrl)): ?>

                    <img
                        src="<?= htmlspecialchars($logoUrl) ?>"
                        alt="<?= htmlspecialchars($siteName) ?>"
                        class="h-11 w-auto max-w-[150px] object-contain"
                    >

                <?php else: ?>

                    <div
                        class="
                            flex h-11 w-11
                            items-center justify-center
                            rounded-xl
                            bg-gradient-to-br
                            from-blue-600 to-cyan-500
                            text-xl font-black text-white
                        "
                    >
                        <?= htmlspecialchars(
                            strtoupper(
                                mb_substr(
                                    $siteName,
                                    0,
                                    1
                                )
                            )
                        ) ?>
                    </div>

                <?php endif; ?>


                <div>

                    <div class="font-black text-slate-900">
                        <?= htmlspecialchars($siteName) ?>
                    </div>

                    <div
                        class="
                            text-[10px]
                            font-bold
                            tracking-[0.2em]
                            text-slate-400
                        "
                    >
                        PORTFOLIO
                    </div>

                </div>

            </a>


            <a
                href="<?= BASE_URL ?>#articles"
                class="inline-flex items-center gap-2
                       px-4 py-2.5 rounded-xl
                       border border-slate-200
                       bg-white
                       text-sm font-semibold
                       text-slate-600
                       hover:border-blue-400
                       hover:text-blue-600
                       transition"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Kembali ke Artikel

            </a>

        </div>

    </div>

</header>



<!-- =========================================================
     ARTICLE
========================================================= -->

<main>

    <article class="max-w-4xl mx-auto px-5 py-12 sm:py-16">


        <!-- CATEGORY -->

        <div class="flex justify-center mb-5">

            <span class="inline-flex items-center
                         px-4 py-1.5
                         rounded-full
                         bg-blue-50
                         text-blue-600
                         text-xs
                         font-bold
                         uppercase
                         tracking-wide">

                <?= htmlspecialchars($category) ?>

            </span>

        </div>


        <!-- TITLE -->

        <h1
            class="text-3xl sm:text-4xl lg:text-5xl
                   font-black
                   leading-tight
                   text-center
                   text-slate-900"
        >

            <?= htmlspecialchars($title) ?>

        </h1>


        <!-- META -->

        <div
            class="mt-5 flex flex-wrap
                   justify-center
                   items-center
                   gap-x-5 gap-y-2
                   text-sm
                   text-slate-500"
        >

            <span class="flex items-center gap-2">

                <i class="fa-solid fa-user text-blue-500"></i>

                <?= htmlspecialchars($author) ?>

            </span>


            <?php if ($dateFormatted): ?>

                <span class="flex items-center gap-2">

                    <i class="fa-regular fa-calendar text-cyan-500"></i>

                    <?= htmlspecialchars($dateFormatted) ?>

                </span>

            <?php endif; ?>

        </div>



        <!-- THUMBNAIL -->

        <?php if ($thumbnailUrl): ?>

            <div
                class="mt-10
                       overflow-hidden
                       rounded-3xl
                       border border-slate-200
                       bg-white
                       shadow-xl shadow-slate-200/50"
            >

                <img
                    src="<?= htmlspecialchars($thumbnailUrl) ?>"
                    alt="<?= htmlspecialchars($title) ?>"
                    class="w-full
                           max-h-[500px]
                           object-cover"
                >

            </div>

        <?php endif; ?>



        <!-- CONTENT -->

        <div class="mt-10">

            <div
                class="
                    bg-white
                    rounded-3xl
                    border border-slate-200
                    shadow-sm

                    px-6 py-8
                    sm:px-10 sm:py-10
                    lg:px-14 lg:py-12
                "
            >

                <div
                    class="
                        prose
                        prose-slate
                        max-w-none

                        prose-p:text-[16px]
                        prose-p:leading-8
                        prose-p:text-slate-600

                        prose-headings:font-black
                        prose-headings:text-slate-900

                        prose-h1:text-3xl
                        prose-h1:leading-tight

                        prose-h2:text-2xl
                        prose-h2:leading-tight
                        prose-h2:mt-10
                        prose-h2:mb-5

                        prose-h3:text-xl
                        prose-h3:leading-tight
                        prose-h3:mt-8
                        prose-h3:mb-4

                        prose-strong:font-bold
                        prose-strong:text-slate-900

                        prose-em:text-slate-700

                        prose-a:text-blue-600
                        prose-a:font-semibold
                        prose-a:no-underline
                        hover:prose-a:underline

                        prose-ul:my-6
                        prose-ol:my-6

                        prose-li:text-slate-600
                        prose-li:leading-7
                        prose-li:my-1

                        prose-blockquote:border-l-4
                        prose-blockquote:border-blue-500
                        prose-blockquote:bg-blue-50
                        prose-blockquote:rounded-r-xl
                        prose-blockquote:px-5
                        prose-blockquote:py-3
                        prose-blockquote:text-slate-600

                        prose-code:text-blue-600
                        prose-code:bg-slate-100
                        prose-code:px-1.5
                        prose-code:py-0.5
                        prose-code:rounded

                        prose-pre:bg-slate-900
                        prose-pre:text-slate-100
                        prose-pre:rounded-2xl
                        prose-pre:p-5

                        prose-img:rounded-2xl
                        prose-img:shadow-lg
                    "
                >

                    <?= $article['content'] ?>

                </div>

            </div>


            <!-- TAGS -->

            <?php if (!empty($tagList)): ?>

                <div class="mt-8 pt-6 border-t border-slate-200">

                    <div class="flex flex-wrap items-center gap-2">

                        <span class="text-sm font-bold text-slate-500 mr-2">
                            Tags:
                        </span>

                        <?php foreach ($tagList as $tag): ?>

                            <span
                                class="
                                    px-3 py-1.5
                                    rounded-lg
                                    bg-slate-100
                                    text-slate-600
                                    text-xs
                                    font-semibold
                                "
                            >
                                #<?= htmlspecialchars($tag) ?>
                            </span>

                        <?php endforeach; ?>

                    </div>

                </div>

            <?php endif; ?>

        </div>



        <!-- BACK -->

        <div class="mt-10 text-center">

            <a
                href="<?= BASE_URL ?>#articles"
                class="inline-flex
                       items-center
                       gap-2
                       px-6 py-3
                       rounded-xl
                       bg-gradient-to-r
                       from-blue-600
                       to-cyan-500
                       text-white
                       font-bold
                       shadow-lg
                       shadow-blue-500/20
                       hover:-translate-y-0.5
                       transition"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Kembali ke Artikel

            </a>

        </div>

    </article>

</main>



<!-- =========================================================
     FOOTER
========================================================= -->

<footer
    class="border-t
           border-slate-200
           bg-white
           py-8"
>

    <div
        class="max-w-6xl
               mx-auto
               px-5
               text-center
               text-sm
               text-slate-400"
    >

        © <?= date('Y') ?> Luhur Sutekno.
        All rights reserved.

    </div>

</footer>


</body>
</html>