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
| Cek Data
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
SELECT id
FROM messages
WHERE id=?
");

$stmt->execute([$id]);

$message = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$message) {

    $_SESSION['error'] = "Pesan tidak ditemukan.";

    header("Location:index.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| Hapus Pesan
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
DELETE FROM messages
WHERE id=?
");

$success = $stmt->execute([$id]);

if ($success) {

    $_SESSION['success'] = "Pesan berhasil dihapus.";

} else {

    $_SESSION['error'] = "Pesan gagal dihapus.";

}

header("Location:index.php");
exit;