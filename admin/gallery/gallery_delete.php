<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";


/*
|--------------------------------------------------------------------------
| GET ID
|--------------------------------------------------------------------------
*/

$id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;


if ($id <= 0) {

    $_SESSION['error'] =
        'ID gallery tidak valid.';

    header(
        'Location: ' .
        BASE_URL .
        'admin/gallery/'
    );

    exit;

}


/*
|--------------------------------------------------------------------------
| GET GALLERY
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        id,
        gambar
    FROM gallery
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([
    $id
]);

$gallery = $stmt->fetch(
    PDO::FETCH_ASSOC
);


if (!$gallery) {

    $_SESSION['error'] =
        'Data gallery tidak ditemukan.';

    header(
        'Location: ' .
        BASE_URL .
        'admin/gallery/'
    );

    exit;

}


/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
*/

try {


    /*
    |--------------------------------------------------------------------------
    | DELETE DATABASE
    |--------------------------------------------------------------------------
    */

    $deleteStmt = $pdo->prepare("
        DELETE FROM gallery
        WHERE id = ?
    ");

    $deleteStmt->execute([
        $id
    ]);


    /*
    |--------------------------------------------------------------------------
    | DELETE IMAGE FILE
    |--------------------------------------------------------------------------
    */

    $imageName =
        $gallery['gambar'] ?? '';


    if ($imageName !== '') {

        $imagePath =
            "../../uploads/gallery/" .
            $imageName;


        if (
            file_exists($imagePath) &&
            is_file($imagePath)
        ) {

            unlink($imagePath);

        }

    }


    /*
    |--------------------------------------------------------------------------
    | SUCCESS
    |--------------------------------------------------------------------------
    */

    $_SESSION['success'] =
        'Gallery berhasil dihapus.';


}
catch (Throwable $e) {


    /*
    |--------------------------------------------------------------------------
    | ERROR
    |--------------------------------------------------------------------------
    */

    $_SESSION['error'] =
        'Gagal menghapus gallery.';

}


/*
|--------------------------------------------------------------------------
| REDIRECT
|--------------------------------------------------------------------------
*/

header(
    'Location: ' .
    BASE_URL .
    'admin/gallery/'
);

exit;