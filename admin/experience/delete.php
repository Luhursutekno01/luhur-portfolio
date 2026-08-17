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
| Ambil Data Experience
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
SELECT logo
FROM experience
WHERE id=?
");

$stmt->execute([$id]);

$experience = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$experience) {

    $_SESSION['error'] = "Data experience tidak ditemukan.";

    header("Location:index.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| Hapus Logo
|--------------------------------------------------------------------------
*/

if (!empty($experience['logo'])) {

    $file = "../../uploads/experience/thumbnail/" . $experience['logo'];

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
DELETE FROM experience
WHERE id=?
");

$success = $stmt->execute([$id]);

if ($success) {

    $_SESSION['success'] = "Experience berhasil dihapus.";

} else {

    $_SESSION['error'] = "Experience gagal dihapus.";

}

header("Location:index.php");
exit;