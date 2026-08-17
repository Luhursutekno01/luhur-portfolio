<?php

/*
|--------------------------------------------------------------------------
| SITE SETTINGS
|--------------------------------------------------------------------------
*/

$siteName = $setting['site_name'] ?? 'Luhur Sutekno';


/*
|--------------------------------------------------------------------------
| AUTO DETECT SETTINGS FILES
|--------------------------------------------------------------------------
| Admin menyimpan file ke:
|
| uploads/settings/logo/
| uploads/settings/profile/
| uploads/settings/favicon/
|
| Jadi frontend tidak perlu menebak nama field database.
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| LOGO
|--------------------------------------------------------------------------
*/

$logoFiles = glob(
    __DIR__ . '/../uploads/settings/logo/*.{jpg,jpeg,png,webp,gif,svg}',
    GLOB_BRACE
);

$logoUrl = '';

if (!empty($logoFiles)) {

    $logoFile = $logoFiles[0];

    $logoUrl =
        BASE_URL .
        'uploads/settings/logo/' .
        rawurlencode(
            basename($logoFile)
        );
}


/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

$profileFiles = glob(
    __DIR__ . '/../uploads/settings/profile/*.{jpg,jpeg,png,webp,gif}',
    GLOB_BRACE
);

$profileUrl = '';

if (!empty($profileFiles)) {

    $profileFile = $profileFiles[0];

    $profileUrl =
        BASE_URL .
        'uploads/settings/profile/' .
        rawurlencode(
            basename($profileFile)
        );
}


/*
|--------------------------------------------------------------------------
| FAVICON
|--------------------------------------------------------------------------
*/

$faviconFiles = glob(
    __DIR__ . '/../uploads/settings/favicon/*.{ico,png,jpg,jpeg,webp}',
    GLOB_BRACE
);

$faviconUrl = '';

if (!empty($faviconFiles)) {

    $faviconFile = $faviconFiles[0];

    $faviconUrl =
        BASE_URL .
        'uploads/settings/favicon/' .
        rawurlencode(
            basename($faviconFile)
        );
}

?>
<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= htmlspecialchars($siteName) ?>
    </title>


    <!-- FAVICON -->

    <?php if (!empty($faviconUrl)): ?>

        <link
            rel="icon"
            href="<?= htmlspecialchars($faviconUrl) ?>?v=<?= time() ?>"
        >

    <?php endif; ?>


    <!-- FONT -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <!-- FONT AWESOME -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    <!-- TAILWIND -->

    <script src="https://cdn.tailwindcss.com"></script>


    <!-- GLOBAL CSS -->

    <link
        rel="stylesheet"
        href="<?= BASE_URL ?>assets/css/style.css?v=<?= time() ?>"
    >

</head>