<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";


/*
|--------------------------------------------------------------------------
| METHOD CHECK
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: create.php");
    exit;

}


/*
|--------------------------------------------------------------------------
| GET FORM DATA
|--------------------------------------------------------------------------
*/

$title          = trim($_POST['title'] ?? '');
$issuer         = trim($_POST['issuer'] ?? '');
$credentialId   = trim($_POST['credential_id'] ?? '');
$credentialUrl  = trim($_POST['credential_url'] ?? '');
$description    = trim($_POST['description'] ?? '');
$issuedDate     = trim($_POST['issued_date'] ?? '');
$expiredDate    = trim($_POST['expired_date'] ?? '');
$status         = trim($_POST['status'] ?? 'publish');
$sortOrder      = (int) ($_POST['sort_order'] ?? 0);


/*
|--------------------------------------------------------------------------
| VALIDATION
|--------------------------------------------------------------------------
*/

$errors = [];


if ($title === '') {

    $errors[] = 'Judul sertifikat wajib diisi.';

}


if (
    $credentialUrl !== '' &&
    !filter_var($credentialUrl, FILTER_VALIDATE_URL)
) {

    $errors[] = 'URL verifikasi tidak valid.';

}


if (!in_array($status, ['publish', 'draft'], true)) {

    $status = 'draft';

}


if ($sortOrder < 0) {

    $sortOrder = 0;

}


/*
|--------------------------------------------------------------------------
| DATE VALIDATION
|--------------------------------------------------------------------------
*/

$issuedDate = $issuedDate !== ''
    ? $issuedDate
    : null;

$expiredDate = $expiredDate !== ''
    ? $expiredDate
    : null;


if (
    $issuedDate &&
    $expiredDate &&
    strtotime($expiredDate) < strtotime($issuedDate)
) {

    $errors[] =
        'Tanggal kedaluwarsa tidak boleh lebih awal dari tanggal terbit.';

}


/*
|--------------------------------------------------------------------------
| IMAGE UPLOAD
|--------------------------------------------------------------------------
*/

$certificateImage = null;


if (
    isset($_FILES['certificate_image']) &&
    $_FILES['certificate_image']['error'] !== UPLOAD_ERR_NO_FILE
) {

    $file = $_FILES['certificate_image'];


    /*
    |--------------------------------------------------------------------------
    | UPLOAD ERROR
    |--------------------------------------------------------------------------
    */

    if ($file['error'] !== UPLOAD_ERR_OK) {

        $errors[] = 'Terjadi kesalahan saat mengupload gambar.';

    } else {

        /*
        |--------------------------------------------------------------------------
        | FILE SIZE
        |--------------------------------------------------------------------------
        */

        $maxSize = 2 * 1024 * 1024;

        if ($file['size'] > $maxSize) {

            $errors[] = 'Ukuran gambar maksimal 2 MB.';

        }


        /*
        |--------------------------------------------------------------------------
        | MIME TYPE
        |--------------------------------------------------------------------------
        */

        $allowedMime = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];


        $finfo = new finfo(FILEINFO_MIME_TYPE);

        $mime = $finfo->file($file['tmp_name']);


        if (!isset($allowedMime[$mime])) {

            $errors[] =
                'Format gambar harus JPG, PNG, atau WEBP.';

        }


        /*
        |--------------------------------------------------------------------------
        | GENERATE FILE NAME
        |--------------------------------------------------------------------------
        */

        if (empty($errors)) {

            $extension = $allowedMime[$mime];

            $certificateImage =
                time() .
                '_' .
                bin2hex(random_bytes(5)) .
                '.' .
                $extension;


            $uploadDir =
                __DIR__ .
                '/../../uploads/certificates/thumbnail/';


            /*
            |--------------------------------------------------------------------------
            | CREATE DIRECTORY
            |--------------------------------------------------------------------------
            */

            if (!is_dir($uploadDir)) {

                mkdir(
                    $uploadDir,
                    0775,
                    true
                );

            }


            $destination =
                $uploadDir .
                $certificateImage;


            /*
            |--------------------------------------------------------------------------
            | MOVE FILE
            |--------------------------------------------------------------------------
            */

            if (
                !move_uploaded_file(
                    $file['tmp_name'],
                    $destination
                )
            ) {

                $errors[] =
                    'Gagal menyimpan gambar sertifikat.';

                $certificateImage = null;

            }

        }

    }

}


/*
|--------------------------------------------------------------------------
| VALIDATION FAILED
|--------------------------------------------------------------------------
*/

if (!empty($errors)) {

    $_SESSION['error'] =
        implode(' ', $errors);

    header(
        "Location: " .
        BASE_URL .
        "admin/certificates/create.php"
    );

    exit;

}


/*
|--------------------------------------------------------------------------
| INSERT DATABASE
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        INSERT INTO certificates
        (
            title,
            issuer,
            certificate_image,
            credential_id,
            credential_url,
            description,
            issued_date,
            expired_date,
            status,
            sort_order
        )
        VALUES
        (
            :title,
            :issuer,
            :certificate_image,
            :credential_id,
            :credential_url,
            :description,
            :issued_date,
            :expired_date,
            :status,
            :sort_order
        )
    ");


    $stmt->execute([

        ':title' =>
            $title,

        ':issuer' =>
            $issuer !== ''
                ? $issuer
                : null,

        ':certificate_image' =>
            $certificateImage,

        ':credential_id' =>
            $credentialId !== ''
                ? $credentialId
                : null,

        ':credential_url' =>
            $credentialUrl !== ''
                ? $credentialUrl
                : null,

        ':description' =>
            $description !== ''
                ? $description
                : null,

        ':issued_date' =>
            $issuedDate,

        ':expired_date' =>
            $expiredDate,

        ':status' =>
            $status,

        ':sort_order' =>
            $sortOrder

    ]);


    $_SESSION['success'] =
        'Sertifikat berhasil ditambahkan.';


    header(
        "Location: " .
        BASE_URL .
        "admin/certificates/"
    );

    exit;


} catch (PDOException $e) {

    /*
    |--------------------------------------------------------------------------
    | DELETE UPLOADED IMAGE IF INSERT FAILS
    |--------------------------------------------------------------------------
    */

    if ($certificateImage) {

        $uploadedFile =
            __DIR__ .
            '/../../uploads/certificates/thumbnail/' .
            $certificateImage;

        if (is_file($uploadedFile)) {

            unlink($uploadedFile);

        }

    }


    $_SESSION['error'] =
        'Gagal menyimpan sertifikat ke database.';


    header(
        "Location: " .
        BASE_URL .
        "admin/certificates/create.php"
    );

    exit;

}