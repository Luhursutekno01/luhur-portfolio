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
        kode,
        nama,
        bendera,
        status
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
| VARIABLE
|--------------------------------------------------------------------------
*/

$kode =
    $language['kode'] ?? '';

$nama =
    $language['nama'] ?? '';

$oldFlag =
    $language['bendera'] ?? '';

$status =
    (int) ($language['status'] ?? 0);

$errors = [];


/*
|--------------------------------------------------------------------------
| UPLOAD CONFIGURATION
|--------------------------------------------------------------------------
*/

$uploadDir =
    "../../uploads/languages/";

$allowedExtensions = [
    'jpg',
    'jpeg',
    'png',
    'webp'
];

$allowedMimeTypes = [
    'image/jpeg',
    'image/png',
    'image/webp'
];

$maxFileSize =
    2 * 1024 * 1024;


/*
|--------------------------------------------------------------------------
| CREATE DIRECTORY
|--------------------------------------------------------------------------
*/

if (!is_dir($uploadDir)) {

    mkdir(
        $uploadDir,
        0755,
        true
    );

}


/*
|--------------------------------------------------------------------------
| PROCESS FORM
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    /*
    |--------------------------------------------------------------------------
    | GET DATA
    |--------------------------------------------------------------------------
    */

    $kode =
        trim(
            $_POST['kode'] ?? ''
        );

    $nama =
        trim(
            $_POST['nama'] ?? ''
        );

    $status =
        isset($_POST['status'])
            ? (int) $_POST['status']
            : 0;


    /*
    |--------------------------------------------------------------------------
    | VALIDATE KODE
    |--------------------------------------------------------------------------
    */

    if ($kode === '') {

        $errors[] =
            'Kode bahasa wajib diisi.';

    }

    elseif (mb_strlen($kode) > 20) {

        $errors[] =
            'Kode bahasa maksimal 20 karakter.';

    }


    /*
    |--------------------------------------------------------------------------
    | VALIDATE NAMA
    |--------------------------------------------------------------------------
    */

    if ($nama === '') {

        $errors[] =
            'Nama bahasa wajib diisi.';

    }

    elseif (mb_strlen($nama) > 100) {

        $errors[] =
            'Nama bahasa maksimal 100 karakter.';

    }


    /*
    |--------------------------------------------------------------------------
    | VALIDATE STATUS
    |--------------------------------------------------------------------------
    */

    if (!in_array(
        $status,
        [0, 1],
        true
    )) {

        $errors[] =
            'Status bahasa tidak valid.';

    }


    /*
    |--------------------------------------------------------------------------
    | CHECK DUPLICATE CODE
    |--------------------------------------------------------------------------
    */

    if ($kode !== '') {

        $checkStmt = $pdo->prepare("
            SELECT id
            FROM languages
            WHERE kode = ?
            AND id != ?
            LIMIT 1
        ");

        $checkStmt->execute([
            $kode,
            $id
        ]);


        if ($checkStmt->fetch()) {

            $errors[] =
                'Kode bahasa tersebut sudah digunakan oleh bahasa lain.';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | NEW FLAG
    |--------------------------------------------------------------------------
    */

    $hasNewFlag =
        isset($_FILES['bendera']) &&
        $_FILES['bendera']['error']
            !== UPLOAD_ERR_NO_FILE;

    $extension = '';


    /*
    |--------------------------------------------------------------------------
    | VALIDATE NEW FLAG
    |--------------------------------------------------------------------------
    */

    if ($hasNewFlag) {

        if (
            $_FILES['bendera']['error']
            !== UPLOAD_ERR_OK
        ) {

            $errors[] =
                'Terjadi kesalahan saat upload bendera.';

        }

        else {

            $file =
                $_FILES['bendera'];

            $originalName =
                $file['name'];

            $tmpName =
                $file['tmp_name'];

            $fileSize =
                (int) $file['size'];


            /*
            |--------------------------------------------------------------------------
            | EXTENSION
            |--------------------------------------------------------------------------
            */

            $extension =
                strtolower(
                    pathinfo(
                        $originalName,
                        PATHINFO_EXTENSION
                    )
                );


            if (
                !in_array(
                    $extension,
                    $allowedExtensions,
                    true
                )
            ) {

                $errors[] =
                    'Format bendera harus JPG, JPEG, PNG, atau WEBP.';

            }


            /*
            |--------------------------------------------------------------------------
            | SIZE
            |--------------------------------------------------------------------------
            */

            if (
                $fileSize > $maxFileSize
            ) {

                $errors[] =
                    'Ukuran bendera maksimal 2 MB.';

            }


            /*
            |--------------------------------------------------------------------------
            | MIME TYPE
            |--------------------------------------------------------------------------
            */

            $finfo =
                new finfo(
                    FILEINFO_MIME_TYPE
                );

            $mimeType =
                $finfo->file(
                    $tmpName
                );


            if (
                !in_array(
                    $mimeType,
                    $allowedMimeTypes,
                    true
                )
            ) {

                $errors[] =
                    'File bendera yang dipilih tidak valid.';

            }


            /*
            |--------------------------------------------------------------------------
            | IMAGE VALIDATION
            |--------------------------------------------------------------------------
            */

            if (
                @getimagesize($tmpName)
                === false
            ) {

                $errors[] =
                    'File bendera yang dipilih bukan gambar yang valid.';

            }

        }

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    if (empty($errors)) {

        $newFileName =
            $oldFlag;

        $newDestination =
            '';

        $oldFlagPath =
            $uploadDir .
            $oldFlag;


        try {


            /*
            |--------------------------------------------------------------------------
            | UPLOAD NEW FLAG
            |--------------------------------------------------------------------------
            */

            if ($hasNewFlag) {

                $randomName =
                    bin2hex(
                        random_bytes(12)
                    );


                $newFileName =
                    date('YmdHis')
                    . '_'
                    . $randomName
                    . '.'
                    . $extension;


                $newDestination =
                    $uploadDir .
                    $newFileName;


                if (
                    !move_uploaded_file(
                        $_FILES['bendera']['tmp_name'],
                        $newDestination
                    )
                ) {

                    throw new Exception(
                        'Gagal menyimpan bendera baru.'
                    );

                }

            }


            /*
            |--------------------------------------------------------------------------
            | UPDATE DATABASE
            |--------------------------------------------------------------------------
            */

            $updateStmt = $pdo->prepare("
                UPDATE languages
                SET
                    kode = :kode,
                    nama = :nama,
                    bendera = :bendera,
                    status = :status
                WHERE id = :id
            ");


            $updateStmt->execute([

                ':kode' =>
                    $kode,

                ':nama' =>
                    $nama,

                ':bendera' =>
                    $newFileName,

                ':status' =>
                    $status,

                ':id' =>
                    $id

            ]);


            /*
            |--------------------------------------------------------------------------
            | DELETE OLD FLAG
            |--------------------------------------------------------------------------
            */

            if (
                $hasNewFlag &&
                !empty($oldFlag) &&
                $oldFlag !== $newFileName &&
                file_exists($oldFlagPath)
            ) {

                unlink(
                    $oldFlagPath
                );

            }


            /*
            |--------------------------------------------------------------------------
            | SUCCESS
            |--------------------------------------------------------------------------
            */

            $_SESSION['success'] =
                'Language berhasil diperbarui.';


            header(
                'Location: '
                . BASE_URL
                . 'admin/languages/'
            );

            exit;

        }

        catch (Throwable $e) {


            /*
            |--------------------------------------------------------------------------
            | REMOVE NEW FILE
            |--------------------------------------------------------------------------
            */

            if (
                !empty($newDestination) &&
                file_exists($newDestination)
            ) {

                unlink(
                    $newDestination
                );

            }


            $errors[] =
                'Gagal memperbarui language.';

        }

    }

}


/*
|--------------------------------------------------------------------------
| ADMIN LAYOUT
|--------------------------------------------------------------------------
*/

include "../layouts/header.php";

include "../layouts/sidebar.php";

include "../layouts/navbar.php";

?>


<main
    class="min-h-screen pt-28 lg:ml-[320px] px-5 lg:px-8 pb-10"
>


    <!-- =========================================================
         PAGE HEADER
    ========================================================== -->

    <div
        class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8"
    >

        <div>

            <h1
                class="text-4xl font-black text-slate-800"
            >

                Edit Language

            </h1>


            <p
                class="text-slate-500 mt-2"
            >

                Perbarui informasi bahasa pada portfolio website Anda.

            </p>

        </div>


        <a
            href="<?= BASE_URL ?>admin/languages/"
            class="px-6 py-3 rounded-2xl border border-slate-300 hover:bg-slate-100 transition"
        >

            <i
                class="fa-solid fa-arrow-left mr-2"
            ></i>

            Kembali

        </a>

    </div>


    <!-- =========================================================
         VALIDATION ERROR
    ========================================================== -->

    <?php if (!empty($errors)): ?>

        <div
            class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5 text-red-700"
        >

            <div class="flex items-start gap-3">

                <i
                    class="fa-solid fa-circle-exclamation mt-1"
                ></i>


                <div>

                    <p
                        class="font-semibold mb-2"
                    >

                        Periksa data berikut:

                    </p>


                    <ul
                        class="list-disc ml-5 space-y-1"
                    >

                        <?php foreach ($errors as $error): ?>

                            <li>

                                <?= htmlspecialchars($error) ?>

                            </li>

                        <?php endforeach; ?>

                    </ul>

                </div>

            </div>

        </div>

    <?php endif; ?>


    <!-- =========================================================
         FORM
    ========================================================== -->

    <form
        action="<?= BASE_URL ?>admin/languages/languages_edit.php?id=<?= $id ?>"
        method="POST"
        enctype="multipart/form-data"
        class="grid lg:grid-cols-3 gap-8"
        id="languageForm"
        novalidate
    >


        <!-- =====================================================
             LEFT
        ====================================================== -->

        <div>

            <div
                class="glass-card rounded-3xl p-6 sticky top-28"
            >

                <h2
                    class="text-xl font-bold mb-6"
                >

                    Bendera Bahasa

                </h2>


                <label
                    id="dropArea"
                    for="bendera"
                    class="group cursor-pointer block"
                >

                    <div
                        class="border-2 border-dashed border-slate-300 rounded-3xl p-6 text-center transition hover:border-primary hover:bg-primary/5"
                    >


                        <!-- PREVIEW -->

                        <div
                            id="previewContainer"
                        >

                            <?php if (!empty($oldFlag)): ?>

                                <img
                                    id="previewImage"
                                    src="<?= BASE_URL ?>uploads/languages/<?= rawurlencode($oldFlag) ?>"
                                    alt="<?= htmlspecialchars($nama) ?>"
                                    class="w-full h-64 object-contain rounded-2xl shadow-lg"
                                >

                            <?php else: ?>

                                <img
                                    id="previewImage"
                                    src=""
                                    alt="Preview Bendera"
                                    class="hidden w-full h-64 object-contain rounded-2xl shadow-lg"
                                >

                            <?php endif; ?>

                        </div>


                        <!-- PLACEHOLDER -->

                        <div
                            id="uploadPlaceholder"
                            class="<?= !empty($oldFlag) ? 'hidden' : '' ?>"
                        >

                            <div
                                class="w-24 h-24 mx-auto rounded-full bg-primary/10 flex items-center justify-center mb-6"
                            >

                                <i
                                    class="fa-solid fa-flag text-5xl text-primary"
                                ></i>

                            </div>


                            <h3
                                class="text-lg font-bold"
                            >

                                Upload Bendera Baru

                            </h3>


                            <p
                                class="text-slate-500 mt-2"
                            >

                                Drag & Drop atau Klik untuk mengganti bendera

                            </p>


                            <p
                                class="text-xs text-slate-400 mt-4"
                            >

                                PNG • JPG • JPEG • WEBP

                                <br>

                                Maksimal 2 MB

                            </p>

                        </div>

                    </div>

                </label>


                <input
                    type="file"
                    name="bendera"
                    id="bendera"
                    accept="image/jpeg,image/png,image/webp"
                    class="hidden"
                >


                <button
                    type="button"
                    id="removeImage"
                    class="hidden mt-5 w-full rounded-2xl bg-red-500 py-3 text-white hover:bg-red-600 transition"
                >

                    <i
                        class="fa-solid fa-trash mr-2"
                    ></i>

                    Batalkan Bendera Baru

                </button>


                <?php if (!empty($oldFlag)): ?>

                    <p
                        class="text-xs text-slate-400 text-center mt-4"
                    >

                        Klik gambar jika ingin menggantinya.

                    </p>

                <?php endif; ?>

            </div>

        </div>


        <!-- =====================================================
             RIGHT
        ====================================================== -->

        <div
            class="lg:col-span-2"
        >

            <div
                class="glass-card rounded-3xl p-8 space-y-6"
            >


                <h2
                    class="text-2xl font-bold"
                >

                    Informasi Language

                </h2>


                <!-- NAMA -->

                <div>

                    <label
                        for="nama"
                        class="block font-semibold mb-2"
                    >

                        Nama Bahasa

                        <span class="text-red-500">*</span>

                    </label>


                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="<?= htmlspecialchars($nama) ?>"
                        maxlength="100"
                        required
                        class="w-full rounded-2xl border border-slate-200 p-4 outline-none focus:ring-2 focus:ring-primary"
                    >

                </div>


                <!-- KODE -->

                <div>

                    <label
                        for="kode"
                        class="block font-semibold mb-2"
                    >

                        Kode Bahasa

                        <span class="text-red-500">*</span>

                    </label>


                    <input
                        type="text"
                        id="kode"
                        name="kode"
                        value="<?= htmlspecialchars($kode) ?>"
                        maxlength="20"
                        required
                        class="w-full rounded-2xl border border-slate-200 p-4 outline-none focus:ring-2 focus:ring-primary"
                    >


                    <p
                        class="text-xs text-slate-400 mt-2"
                    >

                        Gunakan kode bahasa seperti
                        <strong>id</strong>,
                        <strong>en</strong>, atau
                        <strong>de</strong>.

                    </p>

                </div>


                <!-- STATUS -->

                <div>

                    <label
                        for="status"
                        class="block font-semibold mb-2"
                    >

                        Status

                    </label>


                    <select
                        name="status"
                        id="status"
                        class="w-full rounded-2xl border border-slate-200 p-4 outline-none focus:ring-2 focus:ring-primary"
                    >

                        <option
                            value="1"
                            <?= $status === 1 ? 'selected' : '' ?>
                        >

                            Aktif

                        </option>


                        <option
                            value="0"
                            <?= $status === 0 ? 'selected' : '' ?>
                        >

                            Tidak Aktif

                        </option>

                    </select>

                </div>


                <!-- INFORMATION -->

                <div
                    class="rounded-2xl bg-slate-50 border border-slate-200 p-5"
                >

                    <div
                        class="flex gap-3"
                    >

                        <i
                            class="fa-solid fa-circle-info text-primary mt-1"
                        ></i>


                        <div>

                            <p
                                class="font-semibold text-slate-700"
                            >

                                Informasi Language

                            </p>


                            <p
                                class="text-sm text-slate-500 mt-1"
                            >

                                Jika tidak memilih bendera baru,
                                bendera lama akan tetap digunakan.

                            </p>

                        </div>

                    </div>

                </div>


                <!-- SUBMIT -->

                <button
                    type="submit"
                    id="submitButton"
                    class="w-full rounded-2xl bg-primary py-4 font-semibold text-white transition hover:bg-primary-700"
                >

                    <i
                        class="fa-solid fa-floppy-disk mr-2"
                    ></i>

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </form>

</main>


<!-- =========================================================
     SUCCESS ALERT
========================================================== -->

<?php if (isset($_SESSION['success'])): ?>

<script>

document.addEventListener("DOMContentLoaded",function(){

    Swal.fire({

        icon:"success",

        title:"Berhasil",

        text:<?= json_encode($_SESSION['success']) ?>,

        confirmButtonColor:"#2563EB"

    });

});

</script>

<?php unset($_SESSION['success']); ?>

<?php endif; ?>


<!-- =========================================================
     ERROR ALERT
========================================================== -->

<?php if (isset($_SESSION['error'])): ?>

<script>

document.addEventListener("DOMContentLoaded",function(){

    Swal.fire({

        icon:"error",

        title:"Oops...",

        text:<?= json_encode($_SESSION['error']) ?>,

        confirmButtonColor:"#EF4444"

    });

});

</script>

<?php unset($_SESSION['error']); ?>

<?php endif; ?>


<!-- =========================================================
     IMAGE PREVIEW
========================================================== -->

<script>

document.addEventListener(
    "DOMContentLoaded",
    function(){

        const input =
            document.getElementById("bendera");

        const dropArea =
            document.getElementById("dropArea");

        const previewContainer =
            document.getElementById(
                "previewContainer"
            );

        const previewImage =
            document.getElementById(
                "previewImage"
            );

        const uploadPlaceholder =
            document.getElementById(
                "uploadPlaceholder"
            );

        const removeImage =
            document.getElementById(
                "removeImage"
            );

        const form =
            document.getElementById(
                "languageForm"
            );

        const submitButton =
            document.getElementById(
                "submitButton"
            );


        /*
        |--------------------------------------------------------------------------
        | SHOW PREVIEW
        |--------------------------------------------------------------------------
        */

        function showPreview(file){

            if (!file) {

                return;

            }


            const allowedTypes = [

                "image/jpeg",

                "image/png",

                "image/webp"

            ];


            if (
                !allowedTypes.includes(
                    file.type
                )
            ){

                Swal.fire({

                    icon:"error",

                    title:"Format tidak didukung",

                    text:
                        "Gunakan JPG, JPEG, PNG, atau WEBP.",

                    confirmButtonColor:"#EF4444"

                });

                input.value = "";

                return;

            }


            if (
                file.size >
                2 * 1024 * 1024
            ){

                Swal.fire({

                    icon:"error",

                    title:"Ukuran terlalu besar",

                    text:
                        "Ukuran bendera maksimal 2 MB.",

                    confirmButtonColor:"#EF4444"

                });

                input.value = "";

                return;

            }


            const reader =
                new FileReader();


            reader.onload =
                function(event){

                    previewImage.src =
                        event.target.result;


                    previewImage.classList.remove(
                        "hidden"
                    );


                    previewContainer.classList.remove(
                        "hidden"
                    );


                    uploadPlaceholder.classList.add(
                        "hidden"
                    );


                    removeImage.classList.remove(
                        "hidden"
                    );

                };


            reader.readAsDataURL(
                file
            );

        }


        /*
        |--------------------------------------------------------------------------
        | INPUT
        |--------------------------------------------------------------------------
        */

        input.addEventListener(
            "change",
            function(){

                if (
                    this.files &&
                    this.files[0]
                ){

                    showPreview(
                        this.files[0]
                    );

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | REMOVE NEW IMAGE
        |--------------------------------------------------------------------------
        */

        removeImage.addEventListener(
            "click",
            function(){

                input.value = "";


                /*
                |--------------------------------------------------------------------------
                | RESTORE OLD FLAG
                |--------------------------------------------------------------------------
                */

                <?php if (!empty($oldFlag)): ?>

                previewImage.src =
                    "<?= BASE_URL ?>uploads/languages/<?= rawurlencode($oldFlag) ?>";

                previewImage.classList.remove(
                    "hidden"
                );

                previewContainer.classList.remove(
                    "hidden"
                );

                uploadPlaceholder.classList.add(
                    "hidden"
                );

                <?php else: ?>

                previewImage.src = "";

                previewImage.classList.add(
                    "hidden"
                );

                previewContainer.classList.add(
                    "hidden"
                );

                uploadPlaceholder.classList.remove(
                    "hidden"
                );

                <?php endif; ?>


                removeImage.classList.add(
                    "hidden"
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | DRAG OVER
        |--------------------------------------------------------------------------
        */

        dropArea.addEventListener(
            "dragover",
            function(event){

                event.preventDefault();

                this.classList.add(
                    "border-primary",
                    "bg-primary/5"
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | DRAG LEAVE
        |--------------------------------------------------------------------------
        */

        dropArea.addEventListener(
            "dragleave",
            function(){

                this.classList.remove(
                    "border-primary",
                    "bg-primary/5"
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | DROP
        |--------------------------------------------------------------------------
        */

        dropArea.addEventListener(
            "drop",
            function(event){

                event.preventDefault();

                this.classList.remove(
                    "border-primary",
                    "bg-primary/5"
                );


                const files =
                    event.dataTransfer.files;


                if (
                    files &&
                    files.length > 0
                ){

                    const file =
                        files[0];


                    try {

                        const dataTransfer =
                            new DataTransfer();

                        dataTransfer.items.add(
                            file
                        );

                        input.files =
                            dataTransfer.files;

                    }
                    catch(error){

                        console.log(
                            "DataTransfer tidak tersedia.",
                            error
                        );

                    }


                    showPreview(
                        file
                    );

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | PREVENT DOUBLE SUBMIT
        |--------------------------------------------------------------------------
        */

        form.addEventListener(
            "submit",
            function(){

                if (submitButton) {

                    submitButton.disabled =
                        true;

                    submitButton.innerHTML = `

                        <i class="fa-solid fa-spinner fa-spin mr-2"></i>

                        Menyimpan...

                    `;

                }

            }
        );

    }
);

</script>


<?php

include "../layouts/footer.php";

?>