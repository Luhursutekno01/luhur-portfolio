<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";


/*
|--------------------------------------------------------------------------
| VALIDATE ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    $_SESSION['error'] =
        'ID sertifikat tidak valid.';

    header(
        "Location: " .
        BASE_URL .
        "admin/certificates/"
    );

    exit;
}


$id = (int) $_GET['id'];


/*
|--------------------------------------------------------------------------
| GET CERTIFICATE
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM certificates
    WHERE id = ?
");

$stmt->execute([$id]);

$certificate =
    $stmt->fetch(PDO::FETCH_ASSOC);


if (!$certificate) {

    $_SESSION['error'] =
        'Sertifikat tidak ditemukan.';

    header(
        "Location: " .
        BASE_URL .
        "admin/certificates/"
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| DELETE DATABASE
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        DELETE FROM certificates
        WHERE id = ?
    ");

    $stmt->execute([$id]);


    /*
    |--------------------------------------------------------------------------
    | DELETE IMAGE
    |--------------------------------------------------------------------------
    */

    if (!empty($certificate['certificate_image'])) {

        $imagePath =
            __DIR__ .
            '/../../uploads/certificates/thumbnail/' .
            $certificate['certificate_image'];


        if (is_file($imagePath)) {

            unlink($imagePath);

        }

    }


    $_SESSION['success'] =
        'Sertifikat berhasil dihapus.';


} catch (PDOException $e) {

    $_SESSION['error'] =
        'Gagal menghapus sertifikat.';

}


/*
|--------------------------------------------------------------------------
| REDIRECT
|--------------------------------------------------------------------------
*/

header(
    "Location: " .
    BASE_URL .
    "admin/certificates/"
);

exit;