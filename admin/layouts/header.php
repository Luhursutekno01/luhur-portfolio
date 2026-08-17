<?php

$faviconFiles = glob(
    __DIR__ . '/../../uploads/settings/favicon/*.{png,ico,jpg,jpeg,webp,svg}',
    GLOB_BRACE
);

$faviconUrl = '';

if ($faviconFiles !== false && !empty($faviconFiles)) {

    $faviconFilename = basename($faviconFiles[0]);

    $faviconUrl =
        BASE_URL .
        'uploads/settings/favicon/' .
        rawurlencode($faviconFilename);
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#2563EB">
<title>Dashboard Admin | Luhur Sutekno</title>

<?php if (!empty($faviconUrl)): ?>

    <link
        rel="icon"
        href="<?= htmlspecialchars($faviconUrl) ?>?v=<?= time() ?>"
    >

    <link
        rel="shortcut icon"
        href="<?= htmlspecialchars($faviconUrl) ?>?v=<?= time() ?>"
    >

<?php else: ?>

    <link
        rel="icon"
        href="<?= BASE_URL ?>assets/img/favicon.png"
    >

<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link
    href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css"
    rel="stylesheet"
>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
            colors: {
                primary: { DEFAULT:'#2563EB', 50:'#eff6ff', 100:'#dbeafe', 500:'#3b82f6', 600:'#2563EB', 700:'#1d4ed8' },
                secondary: { DEFAULT:'#06B6D4', 500:'#06B6D4', 600:'#0891b2' },
                accent: { DEFAULT:'#14B8A6', 500:'#14B8A6', 600:'#0d9488' },
                darkbg:'#0F172A',
                darkcard:'#1E293B'
            }
        }
    }
};
</script>

<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/dashboard.css">
</head>

<body class="font-sans">

<div class="admin-bg" aria-hidden="true">
    <span class="admin-bg-primary"></span>
    <span class="admin-bg-secondary"></span>
</div>
