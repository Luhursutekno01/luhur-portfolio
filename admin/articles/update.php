<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: index.php");
    exit;

}

$id = (int) $_POST['id'];

$category_id     = (int) $_POST['category'];
$judul           = trim($_POST['title']);
$slug            = trim($_POST['slug']);
$author          = trim($_POST['author']);
$content         = trim($_POST['content']);
$tags            = trim($_POST['tags']);
$status          = trim($_POST['status']);
$seo_title       = trim($_POST['seo_title']);
$seo_description = trim($_POST['seo_description']);

if (
    empty($judul) ||
    empty($slug) ||
    empty($content)
) {

    $_SESSION['error'] = "Data wajib belum lengkap.";

    header("Location: edit.php?id=".$id);
    exit;

}

/*
|--------------------------------------------------------------------------
| Ambil Thumbnail Lama
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("SELECT thumbnail FROM articles WHERE id=?");
$stmt->execute([$id]);

$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {

    $_SESSION['error'] = "Artikel tidak ditemukan.";

    header("Location:index.php");
    exit;

}

$thumbnail = $article['thumbnail'];

/*
|--------------------------------------------------------------------------
| Upload Thumbnail Baru
|--------------------------------------------------------------------------
*/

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

        header("Location:edit.php?id=".$id);

        exit;

    }

    $filename = time()."_".uniqid().".".$ext;

    $uploadDir = "../../uploads/articles/thumbnail/";

    if(!is_dir($uploadDir)){

        mkdir($uploadDir,0777,true);

    }

    move_uploaded_file(

        $_FILES['thumbnail']['tmp_name'],

        $uploadDir.$filename

    );

    /*
    |--------------------------------------------------------------------------
    | Hapus Thumbnail Lama
    |--------------------------------------------------------------------------
    */

    if(
        !empty($thumbnail) &&
        file_exists($uploadDir.$thumbnail)
    ){

        unlink($uploadDir.$thumbnail);

    }

    $thumbnail = $filename;

}

/*
|--------------------------------------------------------------------------
| Update Database
|--------------------------------------------------------------------------
*/

$sql = "

UPDATE articles
SET

category_id=?,
judul=?,
slug=?,
thumbnail=?,
author=?,
content=?,
tags=?,
status=?,
seo_title=?,
seo_description=?

WHERE id=?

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
$status,
$seo_title,
$seo_description,
$id

]);

$_SESSION['success']="Artikel berhasil diperbarui.";

header("Location:index.php");
exit;