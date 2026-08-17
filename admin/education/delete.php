<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    header("Location:index.php");
    exit;

}

$id = (int) $_GET['id'];

/*
|--------------------------------------------------------------------------
| Ambil Data
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
SELECT logo
FROM education
WHERE id=?
");

$stmt->execute([$id]);

$education = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$education) {

    $_SESSION['error'] = "Data pendidikan tidak ditemukan.";

    header("Location:index.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| Hapus Logo
|--------------------------------------------------------------------------
*/

if (!empty($education['logo'])) {

    $file = "../../uploads/education/logo/" . $education['logo'];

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
DELETE FROM education
WHERE id=?
");

$success = $stmt->execute([$id]);

if ($success) {

    $_SESSION['success'] = "Data pendidikan berhasil dihapus.";

} else {

    $_SESSION['error'] = "Data pendidikan gagal dihapus.";

}

header("Location:index.php");
exit;