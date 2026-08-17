<?php

/*
|--------------------------------------------------------------------------
| FOOTER
|--------------------------------------------------------------------------
| Logo diambil dari:
| uploads/settings/logo/
|--------------------------------------------------------------------------
*/

$logoFiles = glob(
    __DIR__ . '/../uploads/settings/logo/*.{png,jpg,jpeg,webp,gif,svg}',
    GLOB_BRACE
);

$logoUrl = !empty($logoFiles)
    ? BASE_URL . 'uploads/settings/logo/' . basename($logoFiles[0])
    : null;

$footerSiteName = $siteName ?? 'Luhur Sutekno';

?>

<footer class="border-t border-slate-200">

    <div class="mx-auto max-w-7xl px-5 py-6 sm:px-6 lg:px-8">

        <div
            class="flex flex-col items-center justify-between gap-5
                   sm:flex-row"
        >

            <!-- =====================================================
                 LOGO + NAMA
            ====================================================== -->

            <a
                href="<?= BASE_URL ?>"
                class="flex items-center gap-3 transition-opacity hover:opacity-80"
            >

                <?php if (!empty($logoUrl)): ?>

                    <img
                        src="<?= htmlspecialchars($logoUrl) ?>"
                        alt="<?= htmlspecialchars($footerSiteName) ?>"
                        class="h-10 w-auto max-w-[150px] object-contain"
                    >

                <?php endif; ?>


                <div class="flex flex-col leading-tight">

                    <span
                        class="text-sm font-extrabold tracking-tight"
                    >
                        <?= htmlspecialchars($footerSiteName) ?>
                    </span>

                    <span
                        class="mt-0.5 text-[9px] font-bold uppercase
                               tracking-[0.2em] text-slate-400"
                    >
                        Portfolio
                    </span>

                </div>

            </a>


            <!-- =====================================================
                 COPYRIGHT
            ====================================================== -->

            <p
                class="text-center text-xs font-medium leading-relaxed"
            >
                Copyright © <?= date('Y'); ?>
                <span class="font-semibold">
                    <?= htmlspecialchars($footerSiteName) ?>
                </span>.
                Made with
                <span class="text-red-500">♥</span>
            </p>


            <!-- =====================================================
                 FOOTER NAVIGATION
            ====================================================== -->

            <nav
                class="flex items-center gap-5"
                aria-label="Footer navigation"
            >

                <a
                    href="<?= BASE_URL ?>"
                    class="text-xs font-semibold transition-colors hover:text-blue-600"
                >
                    Beranda
                </a>

                <a
                    href="<?= BASE_URL ?>#projects"
                    class="text-xs font-semibold transition-colors hover:text-blue-600"
                >
                    Portfolio
                </a>

                <a
                    href="<?= BASE_URL ?>#contact"
                    class="text-xs font-semibold transition-colors hover:text-blue-600"
                >
                    Kontak
                </a>

            </nav>

        </div>

    </div>

</footer>


<!-- =========================================================
     BACK TO TOP
========================================================= -->

<button
    id="backToTop"
    type="button"
    aria-label="Kembali ke atas"
    class="
        fixed bottom-5 right-5 z-50
        flex h-11 w-11 items-center justify-center
        rounded-xl
        bg-blue-600
        text-white
        shadow-lg shadow-blue-600/25
        opacity-0
        translate-y-3
        pointer-events-none
        transition-all duration-300
        hover:-translate-y-1
        hover:bg-blue-700
        focus:outline-none
        focus:ring-2
        focus:ring-blue-500
        focus:ring-offset-2
    "
>
    <i class="fa-solid fa-arrow-up text-sm"></i>
</button>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const backToTop = document.getElementById('backToTop');

    if (!backToTop) {
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | Tampilkan tombol ketika scroll
    |--------------------------------------------------------------------------
    */

    function toggleBackToTop() {

        if (window.scrollY > 400) {

            backToTop.classList.remove(
                'opacity-0',
                'translate-y-3',
                'pointer-events-none'
            );

            backToTop.classList.add(
                'opacity-100',
                'translate-y-0',
                'pointer-events-auto'
            );

        } else {

            backToTop.classList.remove(
                'opacity-100',
                'translate-y-0',
                'pointer-events-auto'
            );

            backToTop.classList.add(
                'opacity-0',
                'translate-y-3',
                'pointer-events-none'
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Scroll listener
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'scroll',
        toggleBackToTop,
        {
            passive: true
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Klik kembali ke atas
    |--------------------------------------------------------------------------
    */

    backToTop.addEventListener('click', function () {

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

    });


    /*
    |--------------------------------------------------------------------------
    | Jalankan sekali saat halaman dibuka
    |--------------------------------------------------------------------------
    */

    toggleBackToTop();

});

</script>


<!-- GOOGLE TRANSLATE -->
<div
    id="google_translate_element"
    aria-hidden="true"
></div>

<script>
function googleTranslateElementInit() {

    new google.translate.TranslateElement(
        {
            pageLanguage: "id",
            includedLanguages: "id,en,de",
            autoDisplay: false
        },
        "google_translate_element"
    );

}
</script>

<script
    src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"
></script>


<!-- SWEETALERT2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<!-- MAIN JAVASCRIPT -->
<script
    src="<?= BASE_URL ?>assets/js/script.js?v=<?= time() ?>"
></script>

</body>
</html>