<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";


/*
|--------------------------------------------------------------------------
| VARIABLE
|--------------------------------------------------------------------------
*/

$judul = '';

$kategori = '';

$errors = [];


/*
|--------------------------------------------------------------------------
| UPLOAD CONFIGURATION
|--------------------------------------------------------------------------
*/

$uploadDir = "../../uploads/gallery/";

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

$maxFileSize = 5 * 1024 * 1024;


/*
|--------------------------------------------------------------------------
| CREATE UPLOAD DIRECTORY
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

    $judul = trim(
        $_POST['judul'] ?? ''
    );

    $kategori = trim(
        $_POST['kategori'] ?? ''
    );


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
    | VALIDATE KATEGORI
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
    | VARIABLE EXTENSION
    |--------------------------------------------------------------------------
    */

    $extension = '';


    /*
    |--------------------------------------------------------------------------
    | VALIDATE IMAGE
    |--------------------------------------------------------------------------
    */

    if (
        !isset($_FILES['gambar']) ||
        $_FILES['gambar']['error'] === UPLOAD_ERR_NO_FILE
    ) {

        $errors[] =
            'Silakan pilih gambar gallery.';

    }

    elseif (
        $_FILES['gambar']['error'] !== UPLOAD_ERR_OK
    ) {

        $errors[] =
            'Terjadi kesalahan saat upload gambar.';

    }

    else {

        $file = $_FILES['gambar'];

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

        $extension = strtolower(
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
        | FILE SIZE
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
        | MIME TYPE
        |--------------------------------------------------------------------------
        */

        $finfo = new finfo(
            FILEINFO_MIME_TYPE
        );

        $mimeType =
            $finfo->file($tmpName);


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
        | IMAGE CHECK
        |--------------------------------------------------------------------------
        */

        if (
            @getimagesize($tmpName) === false
        ) {

            $errors[] =
                'File yang dipilih bukan gambar yang valid.';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | SAVE
    |--------------------------------------------------------------------------
    */

    if (empty($errors)) {

        $newFileName = '';

        $destination = '';

        try {


            /*
            |--------------------------------------------------------------------------
            | GENERATE RANDOM FILE NAME
            |--------------------------------------------------------------------------
            */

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


            $destination =
                $uploadDir
                . $newFileName;


            /*
            |--------------------------------------------------------------------------
            | MOVE FILE
            |--------------------------------------------------------------------------
            */

            if (
                !move_uploaded_file(
                    $tmpName,
                    $destination
                )
            ) {

                throw new Exception(
                    'Gagal menyimpan gambar.'
                );

            }


            /*
            |--------------------------------------------------------------------------
            | INSERT DATABASE
            |--------------------------------------------------------------------------
            */

            $stmt = $pdo->prepare("
                INSERT INTO gallery
                (
                    judul,
                    gambar,
                    kategori
                )
                VALUES
                (
                    :judul,
                    :gambar,
                    :kategori
                )
            ");


            $stmt->execute([

                ':judul' =>
                    $judul,

                ':gambar' =>
                    $newFileName,

                ':kategori' =>
                    $kategori

            ]);


            /*
            |--------------------------------------------------------------------------
            | SUCCESS
            |--------------------------------------------------------------------------
            */

            $_SESSION['success'] =
                'Gallery berhasil ditambahkan.';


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
            | REMOVE UPLOADED FILE
            |--------------------------------------------------------------------------
            */

            if (
                !empty($destination) &&
                file_exists($destination)
            ) {

                unlink($destination);

            }


            $_SESSION['error'] =
                'Gagal menyimpan gallery.';


            $errors[] =
                'Gagal menyimpan gallery.';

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


<main class="min-h-screen pt-28 lg:ml-[320px] px-5 lg:px-8 pb-10">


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

                Tambah Gallery

            </h1>

            <p
                class="text-slate-500 mt-2"
            >

                Tambahkan gambar baru ke gallery website Anda.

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
         VALIDATION ERROR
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
        action="<?= BASE_URL ?>admin/gallery/gallery_add.php"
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

            <div class="glass-card rounded-3xl p-6 sticky top-28">

                <h2 class="text-xl font-bold mb-6">
                    Gambar Gallery
                </h2>

                <label
                    id="dropArea"
                    for="gambar"
                    class="group cursor-pointer block"
                >

                    <div class="border-2 border-dashed border-slate-300 rounded-3xl p-10 text-center transition hover:border-primary hover:bg-primary/5">

                        <!-- PREVIEW -->

                        <div
                            id="previewContainer"
                            class="hidden"
                        >

                            <img
                                id="previewImage"
                                src=""
                                alt="Preview Gallery"
                                class="w-full h-64 object-cover rounded-2xl shadow-lg"
                            >

                        </div>


                        <!-- PLACEHOLDER -->

                        <div id="uploadPlaceholder">

                            <div class="w-24 h-24 mx-auto rounded-full bg-primary/10 flex items-center justify-center mb-6">

                                <i class="fa-solid fa-image text-5xl text-primary"></i>

                            </div>


                            <h3 class="text-lg font-bold">

                                Upload Gambar

                            </h3>


                            <p class="text-slate-500 mt-2">

                                Drag & Drop atau Klik untuk memilih gambar

                            </p>


                            <p class="text-xs text-slate-400 mt-4">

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

                    <i class="fa-solid fa-trash mr-2"></i>

                    Hapus Gambar

                </button>

            </div>

        </div>


        <!-- =====================================================
             RIGHT
        ====================================================== -->

        <div class="lg:col-span-2">

            <div class="glass-card rounded-3xl p-8 space-y-6">

                <h2 class="text-2xl font-bold">
                    Informasi Gallery
                </h2>


                <div>

                    <label class="block font-semibold mb-2">

                        Judul Gallery

                        <span class="text-red-500">*</span>

                    </label>

                    <input
                        type="text"
                        name="judul"
                        value="<?= htmlspecialchars($judul) ?>"
                        required
                        maxlength="255"
                        placeholder="Contoh: Project Website Portfolio"
                        class="w-full rounded-2xl border border-slate-200 p-4 outline-none focus:ring-2 focus:ring-primary"
                    >

                </div>


                <div>

                    <label class="block font-semibold mb-2">

                        Kategori

                        <span class="text-red-500">*</span>

                    </label>

                    <input
                        type="text"
                        name="kategori"
                        value="<?= htmlspecialchars($kategori) ?>"
                        required
                        maxlength="100"
                        placeholder="Contoh: Project, Work, Activity"
                        class="w-full rounded-2xl border border-slate-200 p-4 outline-none focus:ring-2 focus:ring-primary"
                    >

                </div>


                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-5">

                    <div class="flex gap-3">

                        <i class="fa-solid fa-circle-info text-primary mt-1"></i>

                        <div>

                            <p class="font-semibold text-slate-700">
                                Informasi Gambar
                            </p>

                            <p class="text-sm text-slate-500 mt-1">

                                Gunakan gambar dengan kualitas yang baik.
                                Format yang didukung JPG, JPEG, PNG, dan WEBP
                                dengan ukuran maksimal 5 MB.

                            </p>

                        </div>

                    </div>

                </div>


                <button
                    type="submit"
                    id="submitButton"
                    class="w-full rounded-2xl bg-primary py-4 font-semibold text-white transition hover:bg-primary-700"
                >

                    <i class="fa-solid fa-floppy-disk mr-2"></i>

                    Simpan Gallery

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

document.addEventListener(
    "DOMContentLoaded",
    function(){

        Swal.fire({

            icon:"success",

            title:"Berhasil",

            text:<?= json_encode($_SESSION['success']) ?>,

            confirmButtonColor:"#2563EB"

        });

    }
);

</script>

<?php unset($_SESSION['success']); ?>

<?php endif; ?>


<!-- =========================================================
     ERROR ALERT
========================================================== -->

<?php if (isset($_SESSION['error'])): ?>

<script>

document.addEventListener(
    "DOMContentLoaded",
    function(){

        Swal.fire({

            icon:"error",

            title:"Oops...",

            text:<?= json_encode($_SESSION['error']) ?>,

            confirmButtonColor:"#EF4444"

        });

    }
);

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


        /*
        |--------------------------------------------------------------------------
        | SHOW PREVIEW
        |--------------------------------------------------------------------------
        */

        function showPreview(file){

            if (!file) {
                return;
            }


            /*
            |--------------------------------------------------------------------------
            | FILE TYPE
            |--------------------------------------------------------------------------
            */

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


            /*
            |--------------------------------------------------------------------------
            | FILE SIZE
            |--------------------------------------------------------------------------
            */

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


            /*
            |--------------------------------------------------------------------------
            | FILE READER
            |--------------------------------------------------------------------------
            */

            const reader =
                new FileReader();


            reader.onload =
                function(event){

                    previewImage.src =
                        event.target.result;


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


            reader.readAsDataURL(file);

        }


        /*
        |--------------------------------------------------------------------------
        | FILE INPUT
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
        | REMOVE IMAGE
        |--------------------------------------------------------------------------
        */

        removeImage.addEventListener(
            "click",
            function(){

                input.value = "";

                previewImage.src = "";

                previewContainer.classList.add(
                    "hidden"
                );

                uploadPlaceholder.classList.remove(
                    "hidden"
                );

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


                    /*
                    | Masukkan file ke input
                    */

                    try {

                        const dataTransfer =
                            new DataTransfer();

                        dataTransfer.items.add(
                            file
                        );

                        input.files =
                            dataTransfer.files;

                    } catch(error) {

                        console.log(
                            "DataTransfer tidak tersedia.",
                            error
                        );

                    }


                    showPreview(file);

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

                if (
                    submitButton
                ){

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