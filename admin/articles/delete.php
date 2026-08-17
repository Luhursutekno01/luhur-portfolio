<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    header("Location: index.php");
    exit;

}

$id = (int) $_GET['id'];

/*
|--------------------------------------------------------------------------
| Ambil Data Artikel
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
SELECT thumbnail
FROM articles
WHERE id=?
");

$stmt->execute([$id]);

$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {

    $_SESSION['error'] = "Artikel tidak ditemukan.";

    header("Location: index.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| Hapus Thumbnail
|--------------------------------------------------------------------------
*/

if (!empty($article['thumbnail'])) {

    $file = "../../uploads/articles/thumbnail/" . $article['thumbnail'];

    if (file_exists($file)) {

        unlink($file);

    }

}

/*
|--------------------------------------------------------------------------
| Hapus Database
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
DELETE FROM articles
WHERE id=?
");

$stmt->execute([$id]);

$_SESSION['success'] = "Artikel berhasil dihapus.";

header("Location: index.php");
exit;