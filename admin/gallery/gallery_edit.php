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
        judul,
        gambar,
        kategori,
        created_at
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
| VARIABLE
|--------------------------------------------------------------------------
*/

$judul =
    $gallery['judul'] ?? '';

$kategori =
    $gallery['kategori'] ?? '';

$oldImage =
    $gallery['gambar'] ?? '';

$errors = [];


/*
|--------------------------------------------------------------------------
| UPLOAD CONFIG
|--------------------------------------------------------------------------
*/

$uploadDir =
    "../../uploads/gallery/";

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
    5 * 1024 * 1024;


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
| SUBMIT
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    /*
    |--------------------------------------------------------------------------
    | GET FORM DATA
    |--------------------------------------------------------------------------
    */

    $judul =
        trim($_POST['judul'] ?? '');

    $kategori =
        trim($_POST['kategori'] ?? '');


    /*
    |--------------------------------------------------------------------------
    | VALIDATE JUDUL
    |--------------------------------------------------------------------------
    */

    if ($judul === '') {

        $errors[] =
            'Judul gallery wajib diisi.';

    }

    elseif (mb_strlen($judul) > 255) {

        $errors[] =
            'Judul gallery maksimal 255 karakter.';

    }


    /*
    |--------------------------------------------------------------------------
    | VALIDATE CATEGORY
    |--------------------------------------------------------------------------
    */

    if ($kategori === '') {

        $errors[] =
            'Kategori gallery wajib diisi.';

    }

    elseif (mb_strlen($kategori) > 100) {

        $errors[] =
            'Kategori maksimal 100 karakter.';

    }


    /*
    |--------------------------------------------------------------------------
    | NEW IMAGE
    |--------------------------------------------------------------------------
    */

    $hasNewImage = (
        isset($_FILES['gambar']) &&
        $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE
    );

    $extension = '';


    /*
    |--------------------------------------------------------------------------
    | VALIDATE NEW IMAGE
    |--------------------------------------------------------------------------
    */

    if ($hasNewImage) {

        if (
            $_FILES['gambar']['error']
            !== UPLOAD_ERR_OK
        ) {

            $errors[] =
                'Terjadi kesalahan saat upload gambar.';

        }

        else {

            $file =
                $_FILES['gambar'];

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
                    'Format gambar harus JPG, JPEG, PNG, atau WEBP.';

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
                    'Ukuran gambar maksimal 5 MB.';

            }


            /*
            |--------------------------------------------------------------------------
            | MIME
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
                    'File yang dipilih bukan gambar yang valid.';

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
                    'File yang dipilih bukan gambar yang valid.';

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
            $oldImage;

        $newDestination = '';

        $oldImagePath =
            $uploadDir .
            $oldImage;


        try {


            /*
            |--------------------------------------------------------------------------
            | UPLOAD NEW IMAGE
            |--------------------------------------------------------------------------
            */

            if ($hasNewImage) {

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
                        $_FILES['gambar']['tmp_name'],
                        $newDestination
                    )
                ) {

                    throw new Exception(
                        'Gagal menyimpan gambar baru.'
                    );

                }

            }


            /*
            |--------------------------------------------------------------------------
            | UPDATE DATABASE
            |--------------------------------------------------------------------------
            */

            $stmt = $pdo->prepare("
                UPDATE gallery
                SET
                    judul = :judul,
                    gambar = :gambar,
                    kategori = :kategori
                WHERE id = :id
            ");


            $stmt->execute([

                ':judul' =>
                    $judul,

                ':gambar' =>
                    $newFileName,

                ':kategori' =>
                    $kategori,

                ':id' =>
                    $id

            ]);


            /*
            |--------------------------------------------------------------------------
            | DELETE OLD IMAGE
            |--------------------------------------------------------------------------
            */

            if (
                $hasNewImage &&
                !empty($oldImage) &&
                $oldImage !== $newFileName &&
                file_exists($oldImagePath)
            ) {

                unlink(
                    $oldImagePath
                );

            }


            /*
            |--------------------------------------------------------------------------
            | SUCCESS
            |--------------------------------------------------------------------------
            */

            $_SESSION['success'] =
                'Gallery berhasil diperbarui.';


            header(
                'Location: '
                . BASE_URL
                . 'admin/gallery/'
            );

            exit;


        }

        catch (Throwable $e) {


            /*
            |--------------------------------------------------------------------------
            | REMOVE NEW FILE IF DATABASE FAILED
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
                'Gagal memperbarui gallery.';

        }

    }

}


/*
|--------------------------------------------------------------------------
| LAYOUT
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
         HEADER
    ========================================================== -->

    <div
        class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8"
    >

        <div>

            <h1
                class="text-4xl font-black text-slate-800"
            >

                Edit Gallery

            </h1>


            <p
                class="text-slate-500 mt-2"
            >

                Perbarui informasi dan gambar gallery Anda.

            </p>

        </div>


        <a
            href="<?= BASE_URL ?>admin/gallery/"
            class="px-6 py-3 rounded-2xl border border-slate-300 hover:bg-slate-100 transition"
        >

            <i
                class="fa-solid fa-arrow-left mr-2"
            ></i>

            Kembali

        </a>

    </div>


    <!-- =========================================================
         ERROR
    ========================================================== -->

    <?php if (!empty($errors)): ?>

        <div
            class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5 text-red-700"
        >

            <div
                class="flex items-start gap-3"
            >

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
        action="<?= BASE_URL ?>admin/gallery/gallery_edit.php?id=<?= $id ?>"
        method="POST"
        enctype="multipart/form-data"
        class="grid lg:grid-cols-3 gap-8"
        id="galleryForm"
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

                    Gambar Gallery

                </h2>


                <label
                    id="dropArea"
                    for="gambar"
                    class="group cursor-pointer block"
                >

                    <div
                        class="border-2 border-dashed border-slate-300 rounded-3xl p-6 text-center transition hover:border-primary hover:bg-primary/5"
                    >


                        <!-- PREVIEW -->

                        <div
                            id="previewContainer"
                        >

                            <?php if (!empty($oldImage)): ?>

                                <img
                                    id="previewImage"
                                    src="<?= BASE_URL ?>uploads/gallery/<?= rawurlencode($oldImage) ?>"
                                    alt="<?= htmlspecialchars($judul) ?>"
                                    class="w-full h-64 object-cover rounded-2xl shadow-lg"
                                >

                            <?php else: ?>

                                <img
                                    id="previewImage"
                                    src=""
                                    alt="Preview Gallery"
                                    class="hidden w-full h-64 object-cover rounded-2xl shadow-lg"
                                >

                            <?php endif; ?>

                        </div>


                        <!-- PLACEHOLDER -->

                        <div
                            id="uploadPlaceholder"
                            class="<?= !empty($oldImage) ? 'hidden' : '' ?>"
                        >

                            <div
                                class="w-24 h-24 mx-auto rounded-full bg-primary/10 flex items-center justify-center mb-6"
                            >

                                <i
                                    class="fa-solid fa-image text-5xl text-primary"
                                ></i>

                            </div>


                            <h3
                                class="text-lg font-bold"
                            >

                                Upload Gambar Baru

                            </h3>


                            <p
                                class="text-slate-500 mt-2"
                            >

                                Drag & Drop atau Klik untuk mengganti gambar

                            </p>


                            <p
                                class="text-xs text-slate-400 mt-4"
                            >

                                PNG • JPG • JPEG • WEBP

                                <br>

                                Maksimal 5 MB

                            </p>

                        </div>

                    </div>

                </label>


                <input
                    type="file"
                    name="gambar"
                    id="gambar"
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

                    Batalkan Gambar Baru

                </button>


                <?php if (!empty($oldImage)): ?>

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

                    Informasi Gallery

                </h2>


                <!-- JUDUL -->

                <div>

                    <label
                        for="judul"
                        class="block font-semibold mb-2"
                    >

                        Judul Gallery

                        <span class="text-red-500">*</span>

                    </label>


                    <input
                        type="text"
                        id="judul"
                        name="judul"
                        value="<?= htmlspecialchars($judul) ?>"
                        maxlength="255"
                        required
                        class="w-full rounded-2xl border border-slate-200 p-4 outline-none focus:ring-2 focus:ring-primary"
                    >

                </div>


                <!-- KATEGORI -->

                <div>

                    <label
                        for="kategori"
                        class="block font-semibold mb-2"
                    >

                        Kategori

                        <span class="text-red-500">*</span>

                    </label>


                    <input
                        type="text"
                        id="kategori"
                        name="kategori"
                        value="<?= htmlspecialchars($kategori) ?>"
                        maxlength="100"
                        required
                        class="w-full rounded-2xl border border-slate-200 p-4 outline-none focus:ring-2 focus:ring-primary"
                    >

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

                                Informasi Gambar

                            </p>


                            <p
                                class="text-sm text-slate-500 mt-1"
                            >

                                Jika Anda tidak memilih gambar baru,
                                gambar lama akan tetap digunakan.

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
            document.getElementById("gambar");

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
                "galleryForm"
            );

        const submitButton =
            document.getElementById(
                "submitButton"
            );


        let newImageSelected = false;


        /*
        |--------------------------------------------------------------------------
        | SHOW NEW IMAGE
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
                5 * 1024 * 1024
            ){

                Swal.fire({

                    icon:"error",

                    title:"Ukuran terlalu besar",

                    text:
                        "Ukuran gambar maksimal 5 MB.",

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

                    newImageSelected = true;

                };


            reader.readAsDataURL(file);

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

                newImageSelected = false;


                /*
                | Kembali ke gambar lama
                */

                <?php if (!empty($oldImage)): ?>

                previewImage.src =
                    "<?= BASE_URL ?>uploads/gallery/<?= rawurlencode($oldImage) ?>";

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
        | SUBMIT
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