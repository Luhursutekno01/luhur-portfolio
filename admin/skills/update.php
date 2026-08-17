<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location:index.php");
    exit;

}

$id         = (int) $_POST['id'];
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

    header("Location:edit.php?id=".$id);
    exit;

}

if ($icon == "") {

    $_SESSION['error'] = "Icon wajib diisi.";

    header("Location:edit.php?id=".$id);
    exit;

}

if ($percentage < 0 || $percentage > 100) {

    $_SESSION['error'] = "Persentase harus 0 - 100.";

    header("Location:edit.php?id=".$id);
    exit;

}

/*
|--------------------------------------------------------------------------
| UPDATE
|--------------------------------------------------------------------------
*/

$sql = "

UPDATE skills
SET

nama=?,
icon=?,
level=?,
percentage=?,
color=?,
sort_order=?,
status=?

WHERE id=?

";

$stmt = $pdo->prepare($sql);

$success = $stmt->execute([

    $nama,
    $icon,
    $level,
    $percentage,
    $color,
    $sort_order,
    $status,
    $id

]);

if($success){

    $_SESSION['success']="Skill berhasil diperbarui.";

}else{

    $_SESSION['error']="Skill gagal diperbarui.";

}

header("Location:index.php");
exit;