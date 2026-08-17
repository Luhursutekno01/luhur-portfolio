<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location:index.php");
    exit;

}

$nama       = trim($_POST['nama']);
$icon       = trim($_POST['icon']);
$level      = trim($_POST['level']);
$percentage = (int) $_POST['percentage'];
$color      = trim($_POST['color']);
$sort_order = (int) $_POST['sort_order'];
$status     = (int) $_POST['status'];

/*
|--------------------------------------------------------------------------
| VALIDASI
|--------------------------------------------------------------------------
*/

if ($nama == "") {

    $_SESSION['error'] = "Nama skill wajib diisi.";

    header("Location:create.php");
    exit;

}

if ($icon == "") {

    $_SESSION['error'] = "Icon wajib diisi.";

    header("Location:create.php");
    exit;

}

if ($percentage < 0 || $percentage > 100) {

    $_SESSION['error'] = "Persentase harus antara 0 - 100.";

    header("Location:create.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| INSERT
|--------------------------------------------------------------------------
*/

$sql = "

INSERT INTO skills
(
nama,
icon,
level,
percentage,
color,
sort_order,
status
)

VALUES
(
?,?,?,?,?,?,?
)

";

$stmt = $pdo->prepare($sql);

$success = $stmt->execute([

    $nama,
    $icon,
    $level,
    $percentage,
    $color,
    $sort_order,
    $status

]);

if ($success) {

    $_SESSION['success'] = "Skill berhasil ditambahkan.";

} else {

    $_SESSION['error'] = "Skill gagal ditambahkan.";

}

header("Location:index.php");
exit;