<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location:index.php");
    exit;

}

$id         = (int) $_POST['id'];
$oldLogo    = $_POST['old_logo'];

$sekolah    = trim($_POST['sekolah']);
$jurusan    = trim($_POST['jurusan']);
$jenjang    = trim($_POST['jenjang']);
$lokasi     = trim($_POST['lokasi']);
$mulai      = trim($_POST['mulai']);
$selesai    = trim($_POST['selesai']);
$deskripsi  = trim($_POST['deskripsi']);

$logo = $oldLogo;

/*
|--------------------------------------------------------------------------
| VALIDASI
|--------------------------------------------------------------------------
*/

if ($sekolah == "") {

    $_SESSION['error'] = "Nama sekolah wajib diisi.";

    header("Location:edit.php?id=".$id);
    exit;

}

if ($mulai == "") {

    $_SESSION['error'] = "Tahun mulai wajib diisi.";

    header("Location:edit.php?id=".$id);
    exit;

}

/*
|--------------------------------------------------------------------------
| UPLOAD LOGO BARU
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

    // hapus logo lama
    if (!empty($oldLogo)) {

        $oldFile = "../../uploads/education/logo/" . $oldLogo;

        if (file_exists($oldFile)) {

            unlink($oldFile);

        }

    }

    $logo = time() . "_" . uniqid() . "." . $ext;

    move_uploaded_file(

        $_FILES['logo']['tmp_name'],

        "../../uploads/education/logo/" . $logo

    );

}

/*
|--------------------------------------------------------------------------
| UPDATE DATABASE
|--------------------------------------------------------------------------
*/

$sql = "

UPDATE education
SET

sekolah=?,
jurusan=?,
jenjang=?,
lokasi=?,
mulai=?,
selesai=?,
deskripsi=?,
logo=?

WHERE id=?

";

$stmt = $pdo->prepare($sql);

$success = $stmt->execute([

    $sekolah,
    $jurusan,
    $jenjang,
    $lokasi,
    $mulai,
    $selesai,
    $deskripsi,
    $logo,
    $id

]);

if ($success) {

    $_SESSION['success'] = "Data pendidikan berhasil diperbarui.";

} else {

    $_SESSION['error'] = "Data pendidikan gagal diperbarui.";

}

header("Location:index.php");
exit;