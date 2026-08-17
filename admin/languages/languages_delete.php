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
        'ID language tidak valid.';

    header(
        'Location: ' .
        BASE_URL .
        'admin/languages/'
    );

    exit;

}


/*
|--------------------------------------------------------------------------
| GET LANGUAGE
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        id,
        nama,
        bendera
    FROM languages
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([
    $id
]);

$language = $stmt->fetch(
    PDO::FETCH_ASSOC
);


if (!$language) {

    $_SESSION['error'] =
        'Data language tidak ditemukan.';

    header(
        'Location: ' .
        BASE_URL .
        'admin/languages/'
    );

    exit;

}


/*
|--------------------------------------------------------------------------
| DELETE LANGUAGE
|--------------------------------------------------------------------------
*/

try {

    /*
    |--------------------------------------------------------------------------
    | DELETE DATABASE
    |--------------------------------------------------------------------------
    */

    $deleteStmt = $pdo->prepare("
        DELETE FROM languages
        WHERE id = ?
    ");

    $deleteStmt->execute([
        $id
    ]);


    /*
    |--------------------------------------------------------------------------
    | DELETE FLAG FILE
    |--------------------------------------------------------------------------
    */

    $flagName =
        $language['bendera'] ?? '';


    if ($flagName !== '') {

        $flagPath =
            "../../uploads/languages/" .
            $flagName;


        if (
            file_exists($flagPath) &&
            is_file($flagPath)
        ) {

            unlink($flagPath);

        }

    }


    /*
    |--------------------------------------------------------------------------
    | SUCCESS
    |--------------------------------------------------------------------------
    */

    $_SESSION['success'] =
        'Language "' .
        $language['nama'] .
        '" berhasil dihapus.';


}
catch (Throwable $e) {

    /*
    |--------------------------------------------------------------------------
    | ERROR
    |--------------------------------------------------------------------------
    */

    $_SESSION['error'] =
        'Gagal menghapus language.';

}


/*
|--------------------------------------------------------------------------
| REDIRECT
|--------------------------------------------------------------------------
*/

header(
    'Location: ' .
    BASE_URL .
    'admin/languages/'
);

exit;