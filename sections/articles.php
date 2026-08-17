<?php

/*
|--------------------------------------------------------------------------
| ARTICLES SECTION
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/config.php';


/*
|--------------------------------------------------------------------------
| AMBIL ARTIKEL PUBLISHED
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT
        a.id,
        a.category_id,
        a.judul,
        a.slug,
        a.thumbnail,
        a.author,
        a.content,
        a.tags,
        a.views,
        a.status,
        a.created_at,
        bc.nama AS category_name
    FROM articles a
    LEFT JOIN blog_categories bc
        ON bc.id = a.category_id
    WHERE a.status = 'publish'
    ORDER BY a.created_at DESC
    LIMIT 3
");

$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| FUNGSI THUMBNAIL
|--------------------------------------------------------------------------
*/

function articleThumbnailUrl($thumbnail)
{
    if (empty($thumbnail)) {
        return '';
    }

    $thumbnail = trim($thumbnail);

    // Kalau URL lengkap
    if (filter_var($thumbnail, FILTER_VALIDATE_URL)) {
        return $thumbnail;
    }

    $thumbnail = ltrim($thumbnail, '/');

    // Kalau database sudah menyimpan uploads/...
    if (strpos($thumbnail, 'uploads/') === 0) {
        return BASE_URL . $thumbnail;
    }

    // Kalau hanya nama file
    return BASE_URL
        . 'uploads/articles/thumbnail/'
        . $thumbnail;
}

?>

<section
    id="articles"
    class="relative overflow-hidden py-20 sm:py-24"
>

    <!-- BACKGROUND -->

    <div
        class="pointer-events-none
               absolute inset-0
               overflow-hidden"
        aria-hidden="true"
    >

        <div
            class="absolute
                   -top-32
                   -left-32
                   w-96 h-96
                   rounded-full
                   bg-blue-200/30
                   blur-3xl"
        ></div>

        <div
            class="absolute
                   -bottom-32
                   -right-32
                   w-96 h-96
                   rounded-full
                   bg-cyan-200/30
                   blur-3xl"
        ></div>

    </div>


    <div
        class="relative
               max-w-6xl
               mx-auto
               px-5"
    >


        <!-- =====================================================
             HEADING
        ====================================================== -->

        <div class="mx-auto mb-12 max-w-2xl text-center">

            <span
                class="mb-3 inline-block text-xs font-bold uppercase tracking-[0.22em] text-blue-600 dark:text-blue-400"
            >
                ARTIKEL & EDUKASI TECH
            </span>


            <h2
                class="text-4xl font-extrabold tracking-tight  sm:text-5xl dark:text-white"
            >
                Artikel &
                <span
                    class="bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"
                >
                    Insight
                </span>
            </h2>


            <p
                class="mx-auto mt-4 max-w-xl text-sm leading-7 sm:text-base text-slate-600"
            >
                Beberapa tulisan dan pembahasan seputar
                teknologi, pemrograman, dan sistem informasi.
            </p>

        </div>



        <!-- =====================================================
             ARTICLE GRID
        ====================================================== -->

        <?php if (!empty($articles)): ?>

            <div
                class="mt-12
                       grid
                       grid-cols-1
                       sm:grid-cols-2
                       lg:grid-cols-3
                       gap-6"
            >

                <?php foreach ($articles as $article): ?>

                    <?php

                    $thumbnailUrl = articleThumbnailUrl(
                        $article['thumbnail'] ?? ''
                    );

                    $categoryName =
                        $article['category_name']
                        ?? 'Technology';

                    $excerpt = '';

                    if (!empty($article['content'])) {

                        $excerpt = trim(
                            strip_tags(
                                $article['content']
                            )
                        );

                        if (
                            mb_strlen($excerpt) > 120
                        ) {

                            $excerpt =
                                mb_substr(
                                    $excerpt,
                                    0,
                                    120
                                )
                                . '...';
                        }
                    }

                    $date = '';

                    if (!empty($article['created_at'])) {

                        $timestamp = strtotime(
                            $article['created_at']
                        );

                        if ($timestamp !== false) {

                            $date = date(
                                'd M Y',
                                $timestamp
                            );
                        }
                    }

                    ?>

                    <article
                        class="group
                               flex
                               flex-col
                               overflow-hidden
                               rounded-2xl
                               border
                               border-slate-200
                               bg-white
                               shadow-sm
                               transition
                               duration-300
                               hover:-translate-y-1
                               hover:shadow-xl
                               hover:shadow-slate-200/60"
                    >


                        <!-- IMAGE -->

                        <div
                            class="relative
                                   h-48
                                   overflow-hidden
                                   bg-slate-100"
                        >

                            <?php if ($thumbnailUrl): ?>

                                <img
                                    src="<?= htmlspecialchars($thumbnailUrl) ?>"
                                    alt="<?= htmlspecialchars($article['judul']) ?>"
                                    class="h-full
                                           w-full
                                           object-cover
                                           transition
                                           duration-500
                                           group-hover:scale-105"
                                    loading="lazy"
                                >

                            <?php else: ?>

                                <div
                                    class="flex
                                           h-full
                                           w-full
                                           items-center
                                           justify-center
                                           bg-gradient-to-br
                                           from-slate-100
                                           to-blue-50"
                                >

                                    <i
                                        class="fa-regular
                                               fa-image
                                               text-4xl
                                               text-slate-300"
                                    ></i>

                                </div>

                            <?php endif; ?>


                            <!-- CATEGORY -->

                            <span
                                class="absolute
                                       left-4
                                       top-4
                                       rounded-lg
                                       bg-white/95
                                       px-3
                                       py-1.5
                                       text-[11px]
                                       font-bold
                                       text-blue-600
                                       shadow-sm
                                       backdrop-blur"
                            >

                                <?= htmlspecialchars($categoryName) ?>

                            </span>

                        </div>



                        <!-- CONTENT -->

                        <div
                            class="flex
                                   flex-1
                                   flex-col
                                   p-5"
                        >


                            <!-- META -->

                            <div
                                class="flex
                                       items-center
                                       justify-between
                                       gap-3
                                       text-[11px]
                                       text-slate-600"
                            >

                                <span
                                    class="flex
                                           items-center
                                           gap-1.5"
                                >

                                    <i
                                        class="fa-regular
                                               fa-calendar"
                                    ></i>

                                    <?= htmlspecialchars($date) ?>

                                </span>


                                <span
                                    class="flex
                                           items-center
                                           gap-1.5"
                                >

                                    <i
                                        class="fa-regular
                                               fa-eye"
                                    ></i>

                                    <?= number_format(
                                        (int) $article['views']
                                    ) ?>

                                </span>

                            </div>



                            <!-- TITLE -->

                            <h3
                                class="mt-3
                                       text-lg
                                       font-black
                                       leading-snug
                                       text-slate-900
                                       line-clamp-2"
                            >

                                <?= htmlspecialchars(
                                    $article['judul']
                                ) ?>

                            </h3>



                            <!-- EXCERPT -->

                            <p
                                class="mt-3
                                       text-sm
                                       leading-6
                                       text-slate-600
                                       line-clamp-3"
                            >

                                <?= htmlspecialchars(
                                    $excerpt
                                ) ?>

                            </p>



                            <!-- FOOTER -->

                            <div
                                class="mt-auto
                                       pt-5
                                       flex
                                       items-center
                                       justify-between
                                       gap-3"
                            >

                                <span
                                    class="text-xs
                                           font-medium
                                           text-slate-600"
                                >

                                    <?= htmlspecialchars(
                                        $article['author']
                                        ?? 'Luhur Sutekno'
                                    ) ?>

                                </span>


                                <!-- BACA ARTIKEL -->

                                <a
                                    href="<?= BASE_URL ?>article.php?slug=<?= urlencode($article['slug']) ?>"
                                    class="inline-flex
                                           items-center
                                           gap-2
                                           rounded-xl
                                           bg-gradient-to-r
                                           from-blue-600
                                           to-cyan-500
                                           px-4
                                           py-2.5
                                           text-xs
                                           font-bold
                                           text-white
                                           shadow-md
                                           shadow-blue-500/20
                                           transition
                                           hover:-translate-y-0.5
                                           hover:shadow-lg"
                                >

                                    Baca Artikel

                                    <i
                                        class="fa-solid
                                               fa-arrow-right
                                               text-[10px]"
                                    ></i>

                                </a>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>


        <?php else: ?>

            <!-- EMPTY -->

            <div
                class="mt-12
                       rounded-2xl
                       border
                       border-dashed
                       border-slate-300
                       bg-white
                       px-6
                       py-16
                       text-center"
            >

                <div
                    class="mx-auto
                           flex
                           h-16
                           w-16
                           items-center
                           justify-center
                           rounded-2xl
                           bg-blue-50
                           text-blue-500"
                >

                    <i
                        class="fa-regular
                               fa-newspaper
                               text-2xl"
                    ></i>

                </div>


                <h3
                    class="mt-5
                           text-xl
                           font-black
                           text-slate-900"
                >
                    Belum Ada Artikel
                </h3>


                <p
                    class="mt-2
                           text-sm
                           text-slate-500"
                >
                    Artikel yang sudah dipublish akan
                    muncul di sini.
                </p>

            </div>

        <?php endif; ?>


    </div>

</section>