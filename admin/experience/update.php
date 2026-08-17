<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location:index.php");
    exit;

}

$id              = (int) $_POST['id'];
$oldLogo         = $_POST['old_logo'];

$perusahaan      = trim($_POST['perusahaan']);
$jabatan         = trim($_POST['jabatan']);
$lokasi          = trim($_POST['lokasi']);
$mulai           = trim($_POST['mulai']);
$selesai         = trim($_POST['selesai']);
$masih_bekerja   = isset($_POST['masih_bekerja']) ? 1 : 0;
$deskripsi       = trim($_POST['deskripsi']);

$logo = $oldLogo;

/*
|--------------------------------------------------------------------------
| VALIDASI
|--------------------------------------------------------------------------
*/

if ($perusahaan == "") {

    $_SESSION['error'] = "Nama perusahaan wajib diisi.";

    header("Location:edit.php?id=".$id);
    exit;

}

if ($jabatan == "") {

    $_SESSION['error'] = "Jabatan wajib diisi.";

    header("Location:edit.php?id=".$id);
    exit;

}

if ($mulai == "") {

    $_SESSION['error'] = "Tanggal mulai wajib diisi.";

    header("Location:edit.php?id=".$id);
    exit;

}

if (!$masih_bekerja && $selesai == "") {

    $_SESSION['error'] = "Tanggal selesai wajib diisi.";

    header("Location:edit.php?id=".$id);
    exit;

}

/*
|--------------------------------------------------------------------------
| Upload Logo Baru
|--------------------------------------------------------------------------
*/

if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {

    $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));

    $allow = ["jpg","jpeg","png","webp","svg"];

    if (!in_array($ext, $allow)) {

        $_SESSION['error'] = "Format logo tidak didukung.";

        header("Location:edit.php?id=".$id);
        exit;

    }

    if (!empty($oldLogo)) {

        $oldFile = "../../uploads/experience/thumbnail/" . $oldLogo;

        if (file_exists($oldFile)) {

            unlink($oldFile);

        }

    }

    $logo = time() . "_" . uniqid() . "." . $ext;

    move_uploaded_file(

        $_FILES['logo']['tmp_name'],

        "../../uploads/experience/thumbnail/" . $logo

    );

}

/*
|--------------------------------------------------------------------------
| Masih Bekerja
|--------------------------------------------------------------------------
*/

if ($masih_bekerja) {

    $selesai = NULL;

}

/*
|--------------------------------------------------------------------------
| UPDATE DATABASE
|--------------------------------------------------------------------------
*/

$sql = "

UPDATE experience
SET

perusahaan=?,
jabatan=?,
lokasi=?,
mulai=?,
selesai=?,
masih_bekerja=?,
deskripsi=?,
logo=?

WHERE id=?

";

$stmt = $pdo->prepare($sql);

$success = $stmt->execute([

    $perusahaan,
    $jabatan,
    $lokasi,
    $mulai,
    $selesai,
    $masih_bekerja,
    $deskripsi,
    $logo,
    $id

]);

if ($success) {

    $_SESSION['success'] = "Experience berhasil diperbarui.";

} else {

    $_SESSION['error'] = "Experience gagal diperbarui.";

}

header("Location:index.php");
exit;