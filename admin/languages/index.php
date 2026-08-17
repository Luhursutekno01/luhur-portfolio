<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";


/*
|--------------------------------------------------------------------------
| DATA LANGUAGES
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT
        id,
        kode,
        nama,
        bendera,
        status
    FROM languages
    ORDER BY id ASC
");

$languages = $stmt->fetchAll(PDO::FETCH_ASSOC);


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

            <h1 class="text-4xl font-black text-slate-800">

                Languages

            </h1>

            <p class="text-slate-500 mt-2">

                Kelola bahasa yang digunakan pada portfolio website Anda.

            </p>

        </div>


        <a
            href="<?= BASE_URL ?>admin/languages/languages_add.php"
            class="px-6 py-3 rounded-2xl bg-primary text-white font-semibold hover:bg-primary-700 transition"
        >

            <i class="fa-solid fa-plus mr-2"></i>

            Tambah Language

        </a>

    </div>


    <!-- =========================================================
         LANGUAGE LIST
    ========================================================== -->

    <div class="glass-card rounded-3xl overflow-hidden">


        <!-- DESKTOP TABLE -->

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead>

                    <tr class="border-b border-slate-200 bg-slate-50">

                        <th
                            class="px-6 py-5 text-left text-sm font-bold text-slate-600"
                        >

                            #

                        </th>


                        <th
                            class="px-6 py-5 text-left text-sm font-bold text-slate-600"
                        >

                            Bahasa

                        </th>


                        <th
                            class="px-6 py-5 text-left text-sm font-bold text-slate-600"
                        >

                            Kode

                        </th>


                        <th
                            class="px-6 py-5 text-left text-sm font-bold text-slate-600"
                        >

                            Bendera

                        </th>


                        <th
                            class="px-6 py-5 text-left text-sm font-bold text-slate-600"
                        >

                            Status

                        </th>


                        <th
                            class="px-6 py-5 text-right text-sm font-bold text-slate-600"
                        >

                            Aksi

                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php if (!empty($languages)): ?>

                        <?php foreach ($languages as $index => $language): ?>

                            <tr
                                class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition"
                            >


                                <!-- NUMBER -->

                                <td
                                    class="px-6 py-5 text-slate-500"
                                >

                                    <?= $index + 1 ?>

                                </td>


                                <!-- NAME -->

                                <td class="px-6 py-5">

                                    <div
                                        class="flex items-center gap-4"
                                    >

                                        <?php if (!empty($language['bendera'])): ?>

                                            <div
                                                class="w-11 h-11 rounded-xl bg-slate-100 flex items-center justify-center overflow-hidden"
                                            >

                                                <img
                                                    src="<?= BASE_URL ?>uploads/languages/<?= rawurlencode($language['bendera']) ?>"
                                                    alt="<?= htmlspecialchars($language['nama']) ?>"
                                                    class="w-full h-full object-cover"
                                                >

                                            </div>

                                        <?php else: ?>

                                            <div
                                                class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center"
                                            >

                                                <i
                                                    class="fa-solid fa-language text-lg"
                                                ></i>

                                            </div>

                                        <?php endif; ?>


                                        <div>

                                            <p
                                                class="font-bold text-slate-800"
                                            >

                                                <?= htmlspecialchars(
                                                    $language['nama']
                                                ) ?>

                                            </p>

                                            <p
                                                class="text-sm text-slate-400 mt-1"
                                            >

                                                Language

                                            </p>

                                        </div>

                                    </div>

                                </td>


                                <!-- CODE -->

                                <td class="px-6 py-5">

                                    <span
                                        class="inline-flex items-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-700"
                                    >

                                        <?= htmlspecialchars(
                                            $language['kode']
                                        ) ?>

                                    </span>

                                </td>


                                <!-- FLAG -->

                                <td class="px-6 py-5">

                                    <?php if (!empty($language['bendera'])): ?>

                                        <span
                                            class="text-sm text-slate-600"
                                        >

                                            <?= htmlspecialchars(
                                                $language['bendera']
                                            ) ?>

                                        </span>

                                    <?php else: ?>

                                        <span
                                            class="text-sm text-slate-400"
                                        >

                                            Tidak ada

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- STATUS -->

                                <td class="px-6 py-5">

                                    <?php if (
                                        isset($language['status']) &&
                                        (
                                            $language['status'] == 1 ||
                                            $language['status'] === 'active' ||
                                            $language['status'] === 'aktif'
                                        )
                                    ): ?>

                                        <span
                                            class="inline-flex items-center gap-2 rounded-full bg-green-100 px-3 py-2 text-xs font-semibold text-green-700"
                                        >

                                            <span
                                                class="w-2 h-2 rounded-full bg-green-500"
                                            ></span>

                                            Aktif

                                        </span>

                                    <?php else: ?>

                                        <span
                                            class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-500"
                                        >

                                            <span
                                                class="w-2 h-2 rounded-full bg-slate-400"
                                            ></span>

                                            Tidak Aktif

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- ACTION -->

                                <td
                                    class="px-6 py-5"
                                >

                                    <div
                                        class="flex items-center justify-end gap-2"
                                    >


                                        <!-- EDIT -->

                                        <a
                                            href="<?= BASE_URL ?>admin/languages/languages_edit.php?id=<?= (int) $language['id'] ?>"
                                            class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center hover:bg-amber-500 hover:text-white transition"
                                            title="Edit"
                                        >

                                            <i
                                                class="fa-solid fa-pen"
                                            ></i>

                                        </a>


                                        <!-- DELETE -->

                                        <button
                                            type="button"
                                            class="delete-language w-11 h-11 rounded-xl bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-500 hover:text-white transition"
                                            data-id="<?= (int) $language['id'] ?>"
                                            data-name="<?= htmlspecialchars($language['nama']) ?>"
                                            title="Hapus"
                                        >

                                            <i
                                                class="fa-solid fa-trash"
                                            ></i>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <!-- =================================================
                             EMPTY
                        ================================================== -->

                        <tr>

                            <td
                                colspan="6"
                                class="px-6 py-16 text-center"
                            >

                                <div
                                    class="w-20 h-20 mx-auto rounded-2xl bg-primary/10 text-primary flex items-center justify-center"
                                >

                                    <i
                                        class="fa-solid fa-language text-3xl"
                                    ></i>

                                </div>


                                <h2
                                    class="text-2xl font-bold text-slate-800 mt-6"
                                >

                                    Belum Ada Language

                                </h2>


                                <p
                                    class="text-slate-500 mt-2"
                                >

                                    Belum ada bahasa yang ditambahkan.

                                </p>


                                <a
                                    href="<?= BASE_URL ?>admin/languages/languages_add.php"
                                    class="inline-flex items-center gap-2 mt-6 px-6 py-3 rounded-2xl bg-primary text-white font-semibold hover:bg-primary-700 transition"
                                >

                                    <i class="fa-solid fa-plus"></i>

                                    Tambah Language

                                </a>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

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
     DELETE CONFIRMATION
========================================================== -->

<script>

document.addEventListener("DOMContentLoaded",function(){

    document
        .querySelectorAll(".delete-language")
        .forEach(function(button){

            button.addEventListener("click",function(){

                const id =
                    this.dataset.id;

                const name =
                    this.dataset.name;


                Swal.fire({

                    title:"Hapus Language?",

                    text:
                        "Bahasa \"" +
                        name +
                        "\" akan dihapus.",

                    icon:"warning",

                    showCancelButton:true,

                    confirmButtonText:"Ya, Hapus",

                    cancelButtonText:"Batal",

                    confirmButtonColor:"#EF4444",

                    cancelButtonColor:"#64748B"

                }).then(function(result){

                    if(result.isConfirmed){

                        window.location.href =
                            "<?= BASE_URL ?>admin/languages/languages_delete.php?id="
                            + encodeURIComponent(id);

                    }

                });

            });

        });

});

</script>


<?php

include "../layouts/footer.php";

?>