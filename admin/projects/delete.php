<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {

    header("Location: index.php");
    exit;

}

$stmt = $pdo->prepare("
SELECT thumbnail
FROM projects
WHERE id=?
LIMIT 1
");

$stmt->execute([$id]);

$project = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$project) {

    $_SESSION['error'] = "Project tidak ditemukan.";

    header("Location: index.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| Hapus Thumbnail
|--------------------------------------------------------------------------
*/

if (

    !empty($project['thumbnail']) &&

    file_exists("../../uploads/projects/thumbnail/" . $project['thumbnail'])

) {

    unlink("../../uploads/projects/thumbnail/" . $project['thumbnail']);

}

/*
|--------------------------------------------------------------------------
| Hapus Database
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("DELETE FROM projects WHERE id=?");

$stmt->execute([$id]);

$_SESSION['success'] = "Project berhasil dihapus.";

header("Location: index.php");

exit;