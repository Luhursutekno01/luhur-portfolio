<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location:index.php");
    exit;

}

$sekolah   = trim($_POST['sekolah']);
$jurusan   = trim($_POST['jurusan']);
$jenjang   = trim($_POST['jenjang']);
$lokasi    = trim($_POST['lokasi']);
$mulai     = trim($_POST['mulai']);
$selesai   = trim($_POST['selesai']);
$deskripsi = trim($_POST['deskripsi']);

$logo = "";

/*
|--------------------------------------------------------------------------
| VALIDASI
|--------------------------------------------------------------------------
*/

if ($sekolah == "") {

    $_SESSION['error'] = "Nama sekolah wajib diisi.";

    header("Location:create.php");
    exit;

}

if ($mulai == "") {

    $_SESSION['error'] = "Tahun mulai wajib diisi.";

    header("Location:create.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| UPLOAD LOGO
|--------------------------------------------------------------------------
*/

if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {

    $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));

    $allow = ["jpg","jpeg","png","webp","svg"];

    if (!in_array($ext, $allow)) {

        $_SESSION['error'] = "Format logo tidak didukung.";

        header("Location:create.php");
        exit;

    }

    $logo = time() . "_" . uniqid() . "." . $ext;

    move_uploaded_file(

        $_FILES['logo']['tmp_name'],

        "../../uploads/education/logo/" . $logo

    );

}

/*
|--------------------------------------------------------------------------
| INSERT DATABASE
|--------------------------------------------------------------------------
*/

$sql = "

INSERT INTO education
(

sekolah,
jurusan,
jenjang,
lokasi,
mulai,
selesai,
deskripsi,
logo

)

VALUES
(

?,?,?,?,?,?,?,?

)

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
    $logo

]);

if ($success) {

    $_SESSION['success'] = "Data pendidikan berhasil ditambahkan.";

} else {

    $_SESSION['error'] = "Data pendidikan gagal disimpan.";

}

header("Location:index.php");
exit;