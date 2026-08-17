<?php

require "../../includes/auth.php";
require "../../includes/database.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: " . BASE_URL . "admin/projects/");
    exit;
}

$category = (int)$_POST['category'];
$title = trim($_POST['title']);
$slug = trim($_POST['slug']);
$short_description = trim($_POST['short_description']);
$description = trim($_POST['description']);
$technology = trim($_POST['technology']);
$github = trim($_POST['github']);
$demo = trim($_POST['demo']);
$status = trim($_POST['status']);

$thumbnail = "";

if(isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0){

    $allowed = ['jpg','jpeg','png','webp'];

    $ext = strtolower(pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION));

    if(!in_array($ext,$allowed)){
       $_SESSION['error']="Format gambar harus JPG, PNG atau WEBP.";

        header("Location: ".BASE_URL."admin/projects/create.php");

        exit;
    }

    if($_FILES['thumbnail']['size'] > 2 * 1024 * 1024){
        $_SESSION['error']="Ukuran gambar maksimal 2 MB.";

        header("Location: ".BASE_URL."admin/projects/create.php");

        exit;
    }

    $thumbnail = uniqid("project_") . "." . $ext;

    move_uploaded_file(
        $_FILES['thumbnail']['tmp_name'],
        "../../uploads/projects/thumbnail/" . $thumbnail
    );

}

$sql = "INSERT INTO projects
(
category_id,
judul,
slug,
thumbnail,
deskripsi_singkat,
deskripsi,
teknologi,
github,
demo,
status
)
VALUES
(
?,?,?,?,?,?,?,?,?,?
)";

$stmt = $pdo->prepare($sql);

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
    $status
]);

session_start();

$_SESSION['success']="Project berhasil ditambahkan.";

header("Location: ".BASE_URL."admin/projects/");

exit;