<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {

    header("Location: " . BASE_URL . "admin/projects/");
    exit;

}

$id = (int)$_POST['id'];

$title = trim($_POST['title']);
$slug = trim($_POST['slug']);
$category = (int)$_POST['category'];
$technology = trim($_POST['technology']);
$github = trim($_POST['github']);
$demo = trim($_POST['demo']);
$status = trim($_POST['status']);
$short_description = trim($_POST['short_description']);
$description = trim($_POST['description']);

$thumbnail = $_POST['old_thumbnail'];



/*
|--------------------------------------------------------------------------
| VALIDASI
|--------------------------------------------------------------------------
*/

if ($title == "") {

    $_SESSION['error'] = "Judul project wajib diisi.";

    header("Location: edit.php?id=" . $id);
    exit;

}



/*
|--------------------------------------------------------------------------
| UPLOAD THUMBNAIL BARU
|--------------------------------------------------------------------------
*/

if (

    isset($_FILES['thumbnail']) &&
    $_FILES['thumbnail']['error'] == 0

) {

    $allowed = ['jpg','jpeg','png','webp'];

    $ext = strtolower(pathinfo($_FILES['thumbnail']['name'],PATHINFO_EXTENSION));

    if(!in_array($ext,$allowed)){

        $_SESSION['error']="Format gambar tidak didukung.";

        header("Location: edit.php?id=".$id);

        exit;

    }

    if($_FILES['thumbnail']['size'] > 2 * 1024 * 1024){

        $_SESSION['error']="Ukuran gambar maksimal 2 MB.";

        header("Location: edit.php?id=".$id);

        exit;

    }

    $filename = time()."_".uniqid().".".$ext;

    move_uploaded_file(

        $_FILES['thumbnail']['tmp_name'],

        "../../uploads/projects/thumbnail/".$filename

    );



    /*
    |--------------------------------------------------------------------------
    | HAPUS THUMBNAIL LAMA
    |--------------------------------------------------------------------------
    */

    if(

        !empty($_POST['old_thumbnail']) &&

        file_exists("../../uploads/projects/thumbnail/".$_POST['old_thumbnail'])

    ){

        unlink("../../uploads/projects/thumbnail/".$_POST['old_thumbnail']);

    }

    $thumbnail = $filename;

}



/*
|--------------------------------------------------------------------------
| UPDATE DATABASE
|--------------------------------------------------------------------------
*/

$sql="UPDATE projects SET

category_id=?,

judul=?,

slug=?,

thumbnail=?,

deskripsi_singkat=?,

deskripsi=?,

teknologi=?,

github=?,

demo=?,

status=?

WHERE id=?";

$stmt=$pdo->prepare($sql);

$stmt->execute([

$category,

$title,

$slug,

$thumbnail,

$short_description,

$description,

$technology,

$github,

$demo,

$status,

$id

]);



$_SESSION['success']="Project berhasil diperbarui.";



header("Location: index.php");

exit;