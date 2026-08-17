<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location:index.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| Ambil Data
|--------------------------------------------------------------------------
*/

$perusahaan     = trim($_POST['perusahaan']);
$jabatan        = trim($_POST['jabatan']);
$lokasi         = trim($_POST['lokasi']);
$mulai          = trim($_POST['mulai']);
$selesai        = trim($_POST['selesai']);
$masih_bekerja  = isset($_POST['masih_bekerja']) ? 1 : 0;
$deskripsi      = trim($_POST['deskripsi']);

$logo = "";

/*
|--------------------------------------------------------------------------
| Validasi
|--------------------------------------------------------------------------
*/

if ($perusahaan == "") {

    $_SESSION['error'] = "Nama perusahaan wajib diisi.";

    header("Location:create.php");
    exit;

}

if ($jabatan == "") {

    $_SESSION['error'] = "Jabatan wajib diisi.";

    header("Location:create.php");
    exit;

}

if ($mulai == "") {

    $_SESSION['error'] = "Tanggal mulai wajib diisi.";

    header("Location:create.php");
    exit;

}

if (!$masih_bekerja && $selesai == "") {

    $_SESSION['error'] = "Tanggal selesai wajib diisi.";

    header("Location:create.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| Upload Logo
|--------------------------------------------------------------------------
*/

if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {

    $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));

    $allow = ["jpg","jpeg","png","webp","svg"];

    if (!in_array($ext, $allow)) {

        $_SESSION['error']="Format logo tidak didukung.";

        header("Location:create.php");
        exit;

    }

    $logo = time() . "_" . uniqid() . "." . $ext;

    move_uploaded_file(

        $_FILES['logo']['tmp_name'],

        "../../uploads/experience/thumbnail/" . $logo

    );

}

/*
|--------------------------------------------------------------------------
| Jika masih bekerja
|--------------------------------------------------------------------------
*/

if ($masih_bekerja) {

    $selesai = NULL;

}

/*
|--------------------------------------------------------------------------
| Simpan Database
|--------------------------------------------------------------------------
*/

$sql = "

INSERT INTO experience
(

perusahaan,
jabatan,
lokasi,
mulai,
selesai,
masih_bekerja,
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

    $perusahaan,
    $jabatan,
    $lokasi,
    $mulai,
    $selesai,
    $masih_bekerja,
    $deskripsi,
    $logo

]);

if ($success) {

    $_SESSION['success'] = "Experience berhasil ditambahkan.";

} else {

    $_SESSION['error'] = "Experience gagal disimpan.";

}

header("Location:index.php");
exit;