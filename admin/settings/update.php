<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location:index.php");
    exit;

}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if($id <= 0){

    $_SESSION['error']="ID Settings tidak valid.";

    header("Location:index.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| Ambil Data Lama
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("SELECT * FROM settings WHERE id=? LIMIT 1");
$stmt->execute([$id]);

$setting = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$setting){

    $_SESSION['error']="Data settings tidak ditemukan.";

    header("Location:index.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| Ambil Data Form
|--------------------------------------------------------------------------
*/

$site_name        = trim($_POST['site_name'] ?? '');

$hero_badge       = trim($_POST['hero_badge'] ?? '');
$hero_title       = trim($_POST['hero_title'] ?? '');
$typing_text      = trim($_POST['typing_text'] ?? '');
$hero_speciality  = trim($_POST['hero_speciality'] ?? '');
$hero_status      = trim($_POST['hero_status'] ?? '');
$hero_subtitle    = trim($_POST['hero_subtitle'] ?? '');
$about            = trim($_POST['about'] ?? '');

$email            = trim($_POST['email'] ?? '');
$phone            = trim($_POST['phone'] ?? '');
$address          = trim($_POST['address'] ?? '');

$github           = trim($_POST['github'] ?? '');
$linkedin         = trim($_POST['linkedin'] ?? '');
$instagram        = trim($_POST['instagram'] ?? '');
$facebook         = trim($_POST['facebook'] ?? '');
$youtube          = trim($_POST['youtube'] ?? '');

$footer           = trim($_POST['footer'] ?? '');

$primary_color    = trim($_POST['primary_color'] ?? '#2563EB');
$secondary_color  = trim($_POST['secondary_color'] ?? '#0F172A');
$accent_color     = trim($_POST['accent_color'] ?? '#06B6D4');
$background_color = trim($_POST['background_color'] ?? '#F8FAFC');

$dark_mode = isset($_POST['dark_mode']) ? 1 : 0;

/*
|--------------------------------------------------------------------------
| File Lama
|--------------------------------------------------------------------------
*/

$logo          = $setting['logo'];
$profile_photo = $setting['profile_photo'];
$favicon       = $setting['favicon'];
$cv            = $setting['cv'];

/*
|--------------------------------------------------------------------------
| Fungsi Upload
|--------------------------------------------------------------------------
*/

function uploadFile($file,$folder,$oldFile,$allowExt,$maxSize=5242880){

    if(!isset($file) || $file['error']==4){

        return $oldFile;

    }

    if($file['error']!==0){

        return $oldFile;

    }

    if($file['size'] > $maxSize){

        return $oldFile;

    }

    $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));

    if(!in_array($ext,$allowExt)){

        return $oldFile;

    }

    $destination="../../uploads/settings/".$folder."/";

    if(!is_dir($destination)){

        mkdir($destination,0777,true);

    }

    $newName=uniqid()."_".time().".".$ext;

    if(move_uploaded_file($file['tmp_name'],$destination.$newName)){

        if(!empty($oldFile) && file_exists($destination.$oldFile)){

            unlink($destination.$oldFile);

        }

        return $newName;

    }

    return $oldFile;

}

/*
|--------------------------------------------------------------------------
| Upload File
|--------------------------------------------------------------------------
*/

$logo = uploadFile(
    $_FILES['logo'] ?? [],
    "logo",
    $logo,
    ['png','jpg','jpeg','svg','webp'],
    2*1024*1024
);

$profile_photo = uploadFile(
    $_FILES['profile_photo'] ?? [],
    "profile",
    $profile_photo,
    ['png','jpg','jpeg','webp'],
    2*1024*1024
);

$favicon = uploadFile(
    $_FILES['favicon'] ?? [],
    "favicon",
    $favicon,
    ['png','jpg','jpeg','ico','svg','webp'],
    1024*1024
);

$cv = uploadFile(
    $_FILES['cv'] ?? [],
    "cv",
    $cv,
    ['pdf'],
    5*1024*1024
);

/*
|--------------------------------------------------------------------------
| Update Database
|--------------------------------------------------------------------------
*/

try{

    $sql = "

    UPDATE settings SET

        site_name=?,

        logo=?,
        profile_photo=?,
        cv=?,
        favicon=?,

        hero_badge=?,
        hero_title=?,
        typing_text=?,
        hero_speciality=?,
        hero_status=?,
        hero_subtitle=?,
        about=?,

        email=?,
        phone=?,
        address=?,

        github=?,
        linkedin=?,
        instagram=?,
        facebook=?,
        youtube=?,

        footer=?,

        primary_color=?,
        secondary_color=?,
        accent_color=?,
        background_color=?,

        dark_mode=?

    WHERE id=?

    ";

    $stmt = $pdo->prepare($sql);

    $success = $stmt->execute([

        $site_name,

        $logo,
        $profile_photo,
        $cv,
        $favicon,

        $hero_badge,
        $hero_title,
        $typing_text,
        $hero_speciality,
        $hero_status,
        $hero_subtitle,
        $about,

        $email,
        $phone,
        $address,

        $github,
        $linkedin,
        $instagram,
        $facebook,
        $youtube,

        $footer,

        $primary_color,
        $secondary_color,
        $accent_color,
        $background_color,

        $dark_mode,

        $id

    ]);

    if($success){

        $_SESSION['success']="Website Settings berhasil diperbarui.";

    }else{

        $_SESSION['error']="Website Settings gagal diperbarui.";

    }

}catch(PDOException $e){

    $_SESSION['error']="Database Error : ".$e->getMessage();

}

/*
|--------------------------------------------------------------------------
| Redirect
|--------------------------------------------------------------------------
*/

header("Location:index.php");

exit;