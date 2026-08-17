<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: index.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| Ambil Data
|--------------------------------------------------------------------------
*/

$category_id = (int) $_POST['category'];
$judul = trim($_POST['title']);
$slug = trim($_POST['slug']);
$author = trim($_POST['author']);
$content = trim($_POST['content']);
$tags = trim($_POST['tags']);
$status = trim($_POST['status']);
$seo_title = trim($_POST['seo_title']);
$seo_description = trim($_POST['seo_description']);

/*
|--------------------------------------------------------------------------
| Validasi
|--------------------------------------------------------------------------
*/

if (
    empty($judul) ||
    empty($slug) ||
    empty($content)
) {

    $_SESSION['error'] = "Data wajib belum lengkap.";

    header("Location: create.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| Upload Thumbnail
|--------------------------------------------------------------------------
*/

$thumbnail = "";

if (
    isset($_FILES['thumbnail']) &&
    $_FILES['thumbnail']['error'] == 0
) {

    $ext = strtolower(pathinfo(
        $_FILES['thumbnail']['name'],
        PATHINFO_EXTENSION
    ));

    $allowed = ['jpg','jpeg','png','webp'];

    if (!in_array($ext,$allowed)) {

        $_SESSION['error']="Format gambar tidak didukung.";

        header("Location:create.php");

        exit;

    }

    $filename = time()."_".uniqid().".".$ext;

    $uploadDir = "../../uploads/articles/thumbnail/";

    if (!is_dir($uploadDir)) {

        mkdir($uploadDir,0777,true);

    }

    move_uploaded_file(

        $_FILES['thumbnail']['tmp_name'],

        $uploadDir.$filename

    );

    $thumbnail = $filename;

}

/*
|--------------------------------------------------------------------------
| Simpan Database
|--------------------------------------------------------------------------
*/

$sql = "

INSERT INTO articles
(

category_id,
judul,
slug,
thumbnail,
author,
content,
tags,
views,
status,
seo_title,
seo_description

)

VALUES
(

?,?,?,?,?,?,?,?,?,?,?

)

";

$stmt = $pdo->prepare($sql);

$stmt->execute([

$category_id,

$judul,

$slug,

$thumbnail,

$author,

$content,

$tags,

0,

$status,

$seo_title,

$seo_description

]);

$_SESSION['success']="Artikel berhasil ditambahkan.";

header("Location:index.php");
exit;