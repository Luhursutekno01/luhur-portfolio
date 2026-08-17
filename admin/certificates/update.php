<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}


$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {

    $_SESSION['error'] =
        'ID sertifikat tidak valid.';

    header("Location: index.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| GET CURRENT DATA
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM certificates
    WHERE id = ?
");

$stmt->execute([$id]);

$certificate = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$certificate) {

    $_SESSION['error'] =
        'Sertifikat tidak ditemukan.';

    header("Location: index.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| FORM DATA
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
| CURRENT IMAGE
|--------------------------------------------------------------------------
*/

$certificateImage =
    $certificate['certificate_image'];


/*
|--------------------------------------------------------------------------
| NEW IMAGE
|--------------------------------------------------------------------------
*/

if (
    isset($_FILES['certificate_image']) &&
    $_FILES['certificate_image']['error'] !== UPLOAD_ERR_NO_FILE
) {

    $file = $_FILES['certificate_image'];


    if ($file['error'] !== UPLOAD_ERR_OK) {

        $errors[] =
            'Terjadi kesalahan saat mengupload gambar.';

    } else {

        $maxSize =
            2 * 1024 * 1024;


        if ($file['size'] > $maxSize) {

            $errors[] =
                'Ukuran gambar maksimal 2 MB.';
        }


        $allowedMime = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];


        $finfo =
            new finfo(FILEINFO_MIME_TYPE);

        $mime =
            $finfo->file($file['tmp_name']);


        if (!isset($allowedMime[$mime])) {

            $errors[] =
                'Format gambar harus JPG, PNG, atau WEBP.';
        }


        if (empty($errors)) {

            $extension =
                $allowedMime[$mime];


            $newImage =
                time() .
                '_' .
                bin2hex(random_bytes(5)) .
                '.' .
                $extension;


            $uploadDir =
                __DIR__ .
                '/../../uploads/certificates/thumbnail/';


            if (!is_dir($uploadDir)) {

                mkdir(
                    $uploadDir,
                    0775,
                    true
                );
            }


            $destination =
                $uploadDir .
                $newImage;


            if (
                move_uploaded_file(
                    $file['tmp_name'],
                    $destination
                )
            ) {

                /*
                |--------------------------------------------------------------------------
                | DELETE OLD IMAGE
                |--------------------------------------------------------------------------
                */

                if (!empty($certificateImage)) {

                    $oldFile =
                        $uploadDir .
                        $certificateImage;

                    if (is_file($oldFile)) {
                        unlink($oldFile);
                    }
                }


                $certificateImage =
                    $newImage;

            } else {

                $errors[] =
                    'Gagal menyimpan gambar baru.';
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
        "admin/certificates/edit.php?id=" .
        $id
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| UPDATE DATABASE
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        UPDATE certificates
        SET
            title = :title,
            issuer = :issuer,
            certificate_image = :certificate_image,
            credential_id = :credential_id,
            credential_url = :credential_url,
            description = :description,
            issued_date = :issued_date,
            expired_date = :expired_date,
            status = :status,
            sort_order = :sort_order
        WHERE id = :id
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
            $sortOrder,

        ':id' =>
            $id

    ]);


    $_SESSION['success'] =
        'Sertifikat berhasil diperbarui.';


    header(
        "Location: " .
        BASE_URL .
        "admin/certificates/"
    );

    exit;


} catch (PDOException $e) {

    $_SESSION['error'] =
        'Gagal memperbarui sertifikat.';


    header(
        "Location: " .
        BASE_URL .
        "admin/certificates/edit.php?id=" .
        $id
    );

    exit;
}