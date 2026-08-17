<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

include "../layouts/header.php";
include "../layouts/sidebar.php";
include "../layouts/navbar.php";

/*
|--------------------------------------------------------------------------
| Ambil Data Settings
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("SELECT * FROM settings LIMIT 1");
$setting = $stmt->fetch(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Jika belum ada data
|--------------------------------------------------------------------------
*/

if (!$setting) {

    $pdo->exec("INSERT INTO settings(site_name) VALUES('Portfolio')");

    $stmt = $pdo->query("SELECT * FROM settings LIMIT 1");
    $setting = $stmt->fetch(PDO::FETCH_ASSOC);

}

?>

<main class="mt-20 lg:ml-72 p-5 lg:p-8">

<div class="glass-card rounded-3xl p-8 mb-10">

    <div class="flex items-center justify-between flex-wrap gap-6">

        <div>

            <span class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-4 py-2 text-primary font-semibold">

                <i class="fa-solid fa-gear"></i>

                Website Configuration

            </span>

            <h1 class="text-4xl font-black mt-5">

                Website Settings

            </h1>

            <p class="text-slate-500 mt-3">

                Kelola identitas website, Hero, kontak, sosial media, tema, dan seluruh konfigurasi portfolio Anda.

            </p>

        </div>

        <div class="hidden lg:flex items-center justify-center">

            <div class="w-28 h-28 rounded-full bg-primary/10 flex items-center justify-center">

                <i class="fa-solid fa-sliders text-5xl text-primary"></i>

            </div>

        </div>

    </div>

</div>

<form
action="<?= BASE_URL ?>admin/settings/update.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="id"
value="<?= $setting['id']; ?>">

<!-- ===================================================== -->
<!-- WEBSITE IDENTITY -->
<!-- ===================================================== -->

<div class="glass-card rounded-3xl p-8 mb-8">

<h2 class="text-2xl font-bold mb-8">

<i class="fa-solid fa-globe text-primary mr-2"></i>

Website Identity

</h2>

<div class="grid lg:grid-cols-3 gap-8">

<!-- Site Name -->

<div>

<label class="block font-semibold mb-2">

Site Name

</label>

<input

type="text"

name="site_name"

value="<?= htmlspecialchars($setting['site_name']); ?>"

class="w-full rounded-2xl border border-slate-200 p-4">

</div>

<!-- ========================================= -->
<!-- LOGO WEBSITE -->
<!-- ========================================= -->

<div class="glass-card rounded-3xl p-6">

    <h3 class="text-xl font-bold mb-6">

        <i class="fa-solid fa-image text-primary mr-2"></i>

        Logo Website

    </h3>

    <label
        for="logo"
        class="cursor-pointer block">

        <div
            class="border-2 border-dashed border-slate-300 rounded-3xl p-10 text-center hover:border-primary transition">

            <div
                class="w-24 h-24 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-5">

                <i
                    class="fa-solid fa-image text-4xl text-primary"></i>

            </div>

            <h4 class="font-bold text-lg">

                Upload Logo

            </h4>

            <p class="text-slate-500 mt-2">

                Klik atau Drag & Drop

            </p>

            <p class="text-sm text-slate-400 mt-3">

                PNG • JPG • SVG

            </p>

        </div>

    </label>

    <input

        id="logo"

        type="file"

        name="logo"

        accept="image/*"

        class="hidden">

    <div class="mt-8 flex justify-center">

        <?php if(!empty($setting['logo'])): ?>

            <img

                id="logoPreview"

                src="<?= BASE_URL ?>uploads/settings/logo/<?= $setting['logo']; ?>"

                class="w-36 rounded-2xl shadow-lg">

        <?php else: ?>

            <img

                id="logoPreview"

                class="hidden w-36 rounded-2xl shadow-lg">

        <?php endif; ?>

    </div>

</div>

<!-- ========================================= -->
<!-- PROFILE PHOTO -->
<!-- ========================================= -->

<div class="glass-card rounded-3xl p-6">

    <h3 class="text-xl font-bold mb-6">

        <i class="fa-solid fa-user text-primary mr-2"></i>

        Foto Profil

    </h3>

    <label
        for="profile_photo"
        class="cursor-pointer block">

        <div
            class="border-2 border-dashed border-slate-300 rounded-3xl p-10 text-center hover:border-primary transition">

            <div
                class="w-28 h-28 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-5 overflow-hidden">

                <?php if(!empty($setting['profile_photo'])): ?>

                    <img

                        id="profilePreview"

                        src="<?= BASE_URL ?>uploads/settings/profile/<?= $setting['profile_photo']; ?>"

                        class="w-full h-full object-cover">

                <?php else: ?>

                    <img

                        id="profilePreview"

                        class="hidden w-full h-full object-cover">

                    <i
                        id="profileIcon"
                        class="fa-solid fa-user text-5xl text-slate-400"></i>

                <?php endif; ?>

            </div>

            <h4 class="font-bold text-lg">

                Upload Foto Profil

            </h4>

            <p class="text-slate-500 mt-2">

                Klik untuk memilih gambar

            </p>

            <p class="text-sm text-slate-400 mt-3">

                JPG • PNG • WEBP

            </p>

        </div>

    </label>

    <input

        id="profile_photo"

        type="file"

        name="profile_photo"

        accept="image/*"

        class="hidden">

</div>

<!-- ========================================= -->
<!-- CURRICULUM VITAE -->
<!-- ========================================= -->

<div class="glass-card rounded-3xl p-6">

    <h3 class="text-xl font-bold mb-6">

        <i class="fa-solid fa-file-pdf text-red-500 mr-2"></i>

        Curriculum Vitae

    </h3>

    <label
        for="cv"
        class="cursor-pointer block">

        <div
            class="border-2 border-dashed border-slate-300 rounded-3xl p-10 text-center hover:border-primary transition">

            <div
                class="w-24 h-24 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-5">

                <i
                    class="fa-solid fa-file-pdf text-5xl text-red-500"></i>

            </div>

            <h4 class="font-bold text-lg">

                Upload CV

            </h4>

            <p class="text-slate-500 mt-2">

                Format PDF

            </p>

            <p class="text-sm text-slate-400 mt-3">

                Maksimal 5 MB

            </p>

        </div>

    </label>

    <input

        id="cv"

        type="file"

        name="cv"

        accept=".pdf"

        class="hidden">

    <?php if(!empty($setting['cv'])): ?>

        <div class="mt-6 rounded-2xl bg-slate-50 border border-slate-200 p-4">

            <div class="flex items-center gap-3">

                <i class="fa-solid fa-file-pdf text-3xl text-red-500"></i>

                <div>

                    <p class="font-semibold">

                        <?= htmlspecialchars($setting['cv']); ?>

                    </p>

                    <a

                        href="<?= BASE_URL ?>uploads/settings/cv/<?= $setting['cv']; ?>"

                        target="_blank"

                        class="text-primary text-sm font-semibold">

                        Lihat CV

                    </a>

                </div>

            </div>

        </div>

    <?php endif; ?>

</div>

<!-- ========================================= -->
<!-- FAVICON -->
<!-- ========================================= -->

<div class="glass-card rounded-3xl p-6">

    <h3 class="text-xl font-bold mb-6">

        <i class="fa-solid fa-earth-asia text-primary mr-2"></i>

        Favicon

    </h3>

    <label
        for="favicon"
        class="cursor-pointer block">

        <div
            class="border-2 border-dashed border-slate-300 rounded-3xl p-10 text-center hover:border-primary transition">

            <div
                class="w-20 h-20 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-5">

                <i
                    class="fa-solid fa-globe text-4xl text-primary"></i>

            </div>

            <h4 class="font-bold text-lg">

                Upload Favicon

            </h4>

            <p class="text-slate-500 mt-2">

                PNG • ICO • SVG

            </p>

        </div>

    </label>

    <input

        id="favicon"

        type="file"

        name="favicon"

        accept="image/*"

        class="hidden">

    <div class="mt-6 flex justify-center">

        <?php if(!empty($setting['favicon'])): ?>

            <img

                id="faviconPreview"

                src="<?= BASE_URL ?>uploads/settings/favicon/<?= $setting['favicon']; ?>"

                class="w-20 h-20 rounded-2xl shadow">

        <?php else: ?>

            <img

                id="faviconPreview"

                class="hidden w-20 h-20 rounded-2xl shadow">

        <?php endif; ?>

    </div>

</div>

</div>

</div>

<!-- ===================================================== -->
<!-- HERO SECTION -->
<!-- ===================================================== -->

<div class="glass-card rounded-3xl p-8 mb-8">

<h2 class="text-2xl font-bold mb-8">

<i class="fa-solid fa-star text-primary mr-2"></i>

Hero Section

</h2>

<div class="space-y-6">
    <div>

    <label class="block font-semibold mb-2">

        Hero Badge

    </label>

    <input

        type="text"

        name="hero_badge"

        value="<?= htmlspecialchars($setting['hero_badge']); ?>"

        placeholder="🚀 Open For Work & Collaboration"

        class="w-full rounded-2xl border border-slate-200 p-4">

</div>

<div>

<label class="block font-semibold mb-2">

Hero Title

</label>

<input

type="text"

name="hero_title"

value="<?= htmlspecialchars($setting['hero_title']); ?>"

placeholder="Halo, Saya Luhur Sutekno"

class="w-full rounded-2xl border border-slate-200 p-4">

</div>

<div>

<label class="block font-semibold mb-2">

Typing Text

</label>

<input

type="text"

name="typing_text"

value="<?= htmlspecialchars($setting['typing_text']); ?>"

placeholder="Web Developer|System Analyst|Freelancer"

class="w-full rounded-2xl border border-slate-200 p-4">

<p class="text-sm text-slate-500 mt-2">

Pisahkan setiap profesi menggunakan tanda <strong>|</strong>

</p>

</div>

<div>

    <label class="block font-semibold mb-2">

        Hero Speciality

    </label>

    <input

        type="text"

        name="hero_speciality"

        value="<?= htmlspecialchars($setting['hero_speciality']); ?>"

        placeholder="Full Stack Web Developer"

        class="w-full rounded-2xl border border-slate-200 p-4">

</div>

<div>

    <label class="block font-semibold mb-2">

        Hero Status

    </label>

    <input

        type="text"

        name="hero_status"

        value="<?= htmlspecialchars($setting['hero_status'] ?? ''); ?>"

        placeholder="Mahasiswa Sistem Informasi"

        class="w-full rounded-2xl border border-slate-200 p-4">

</div>

<div>

<label class="block font-semibold mb-2">

Hero Subtitle

</label>

<textarea

name="hero_subtitle"

rows="4"

class="w-full rounded-2xl border border-slate-200 p-4 resize-none"><?= htmlspecialchars($setting['hero_subtitle']); ?></textarea>

</div>

<div>

<label class="block font-semibold mb-2">

About Me

</label>

<textarea

name="about"

rows="8"

class="w-full rounded-2xl border border-slate-200 p-4 resize-none"><?= htmlspecialchars($setting['about']); ?></textarea>

</div>

</div>

<!-- ========================================= -->
<!-- LIVE HERO PREVIEW -->
<!-- ========================================= -->

<div class="glass-card rounded-3xl p-8">

    <p class="text-sm uppercase tracking-widest text-primary font-semibold">

        Preview

    </p>

    <div class="mt-6">

        <span
            class="inline-flex items-center gap-2 rounded-full bg-blue-100 text-primary px-4 py-2 font-semibold">

            <?= htmlspecialchars($setting['hero_badge']); ?>

        </span>

    </div>

    <h2 class="text-4xl font-black mt-8 leading-tight">

        <?= nl2br(htmlspecialchars($setting['hero_title'])); ?>

    </h2>

    <h3 class="text-xl text-primary font-bold mt-5">

        <?= htmlspecialchars($setting['hero_speciality']); ?>

    </h3>

    <p class="mt-3 text-slate-500">

        <?= htmlspecialchars($setting['hero_status']); ?>

    </p>

    <p class="mt-8 leading-8 text-slate-600">

        <?= nl2br(htmlspecialchars($setting['hero_subtitle'])); ?>

    </p>

</div>

</div>

<!-- ===================================================== -->
<!-- CONTACT & SOCIAL -->
<!-- ===================================================== -->

<div class="grid lg:grid-cols-2 gap-8 mb-8">

    <!-- ================= CONTACT ================= -->

    <div class="glass-card rounded-3xl p-8">

        <h2 class="text-2xl font-bold mb-8">

            <i class="fa-solid fa-address-book text-primary mr-2"></i>

            Contact Information

        </h2>

        <div class="space-y-6">

            <div>

                <label class="block font-semibold mb-2">

                    📧 Email

                </label>

                <input

                    type="email"

                    name="email"

                    value="<?= htmlspecialchars($setting['email']); ?>"

                    class="w-full rounded-2xl border border-slate-200 p-4">

            </div>

            <div>

                <label class="block font-semibold mb-2">

                    📱 WhatsApp

                </label>

                <input

                    type="text"

                    name="phone"

                    value="<?= htmlspecialchars($setting['phone']); ?>"

                    class="w-full rounded-2xl border border-slate-200 p-4">

            </div>

            <div>

                <label class="block font-semibold mb-2">

                    📍 Address

                </label>

                <textarea

                    rows="5"

                    name="address"

                    class="w-full rounded-2xl border border-slate-200 p-4 resize-none"><?= htmlspecialchars($setting['address']); ?></textarea>

            </div>

        </div>

    </div>

    <!-- ================= SOCIAL ================= -->

    <div class="glass-card rounded-3xl p-8">

        <h2 class="text-2xl font-bold mb-8">

            <i class="fa-solid fa-share-nodes text-primary mr-2"></i>

            Social Media

        </h2>

        <div class="space-y-5">

            <div>

                <label class="font-semibold block mb-2">

                    <i class="fa-brands fa-github mr-2"></i>

                    Github

                </label>

                <input

                    type="text"

                    name="github"

                    value="<?= htmlspecialchars($setting['github']); ?>"

                    class="w-full rounded-2xl border border-slate-200 p-4">

            </div>

            <div>

                <label class="font-semibold block mb-2">

                    <i class="fa-brands fa-linkedin mr-2 text-blue-600"></i>

                    LinkedIn

                </label>

                <input

                    type="text"

                    name="linkedin"

                    value="<?= htmlspecialchars($setting['linkedin']); ?>"

                    class="w-full rounded-2xl border border-slate-200 p-4">

            </div>

            <div>

                <label class="font-semibold block mb-2">

                    <i class="fa-brands fa-instagram mr-2 text-pink-500"></i>

                    Instagram

                </label>

                <input

                    type="text"

                    name="instagram"

                    value="<?= htmlspecialchars($setting['instagram']); ?>"

                    class="w-full rounded-2xl border border-slate-200 p-4">

            </div>

            <div>

                <label class="font-semibold block mb-2">

                    <i class="fa-brands fa-facebook mr-2 text-blue-700"></i>

                    Facebook

                </label>

                <input

                    type="text"

                    name="facebook"

                    value="<?= htmlspecialchars($setting['facebook']); ?>"

                    class="w-full rounded-2xl border border-slate-200 p-4">

            </div>

            <div>

                <label class="font-semibold block mb-2">

                    <i class="fa-brands fa-youtube mr-2 text-red-600"></i>

                    YouTube

                </label>

                <input

                    type="text"

                    name="youtube"

                    value="<?= htmlspecialchars($setting['youtube']); ?>"

                    class="w-full rounded-2xl border border-slate-200 p-4">

            </div>

        </div>

    </div>

</div>

<!-- ===================================================== -->
<!-- THEME WEBSITE -->
<!-- ===================================================== -->

<div class="glass-card rounded-3xl p-8 mb-8">

    <h2 class="text-2xl font-bold mb-8">

    <i class="fa-solid fa-palette text-primary mr-2"></i>

    Theme Website

    </h2>

    <div class="grid lg:grid-cols-2 xl:grid-cols-4 gap-6">

        <!-- PRIMARY -->

        <div class="rounded-3xl border border-slate-200 p-6">

            <div
                class="w-full h-24 rounded-2xl mb-5 shadow"
                style="background:<?= htmlspecialchars($setting['primary_color']); ?>">

            </div>

            <label class="font-bold">

                Primary Color

            </label>

            <input

                type="color"

                name="primary_color"

                value="<?= htmlspecialchars($setting['primary_color']); ?>"

                class="w-full h-14 mt-4 rounded-xl cursor-pointer">

            <input

                type="text"

                value="<?= htmlspecialchars($setting['primary_color']); ?>"

                readonly

                class="mt-4 w-full rounded-xl border p-3 bg-slate-50">

        </div>

        <!-- SECONDARY -->

        <div class="rounded-3xl border border-slate-200 p-6">

            <div
                class="w-full h-24 rounded-2xl mb-5 shadow"
                style="background:<?= htmlspecialchars($setting['secondary_color']); ?>">

            </div>

            <label class="font-bold">

                Secondary

            </label>

            <input

                type="color"

                name="secondary_color"

                value="<?= htmlspecialchars($setting['secondary_color']); ?>"

                class="w-full h-14 mt-4 rounded-xl cursor-pointer">

            <input

                type="text"

                value="<?= htmlspecialchars($setting['secondary_color']); ?>"

                readonly

                class="mt-4 w-full rounded-xl border p-3 bg-slate-50">

        </div>

        <!-- ACCENT -->

        <div class="rounded-3xl border border-slate-200 p-6">

            <div
                class="w-full h-24 rounded-2xl mb-5 shadow"
                style="background:<?= htmlspecialchars($setting['accent_color']); ?>">

            </div>

            <label class="font-bold">

                Accent

            </label>

            <input

                type="color"

                name="accent_color"

                value="<?= htmlspecialchars($setting['accent_color']); ?>"

                class="w-full h-14 mt-4 rounded-xl cursor-pointer">

            <input

                type="text"

                value="<?= htmlspecialchars($setting['accent_color']); ?>"

                readonly

                class="mt-4 w-full rounded-xl border p-3 bg-slate-50">

        </div>

        <!-- BACKGROUND -->

        <div class="rounded-3xl border border-slate-200 p-6">

            <div
                class="w-full h-24 rounded-2xl mb-5 border shadow"
                style="background:<?= htmlspecialchars($setting['background_color']); ?>">

            </div>

            <label class="font-bold">

                Background

            </label>

            <input

                type="color"

                name="background_color"

                value="<?= htmlspecialchars($setting['background_color']); ?>"

                class="w-full h-14 mt-4 rounded-xl cursor-pointer">

            <input

                type="text"

                value="<?= htmlspecialchars($setting['background_color']); ?>"

                readonly

                class="mt-4 w-full rounded-xl border p-3 bg-slate-50">

        </div>

    </div>

    <!-- DARK MODE -->

    <div class="mt-10 rounded-3xl border border-slate-200 p-6">

        <label class="flex items-center justify-between">

            <div>

                <h4 class="font-bold text-lg">

                    Dark Mode

                </h4>

                <p class="text-slate-500 text-sm mt-1">

                    Aktifkan mode gelap untuk tampilan website.

                </p>

            </div>

            <input

                type="checkbox"

                name="dark_mode"

                value="1"

                <?= $setting['dark_mode'] ? 'checked' : ''; ?>

                class="w-6 h-6">

        </label>

    </div>

</div>

<!-- ===================================================== -->
<!-- FOOTER -->
<!-- ===================================================== -->

<div class="glass-card rounded-3xl p-8 mb-8">

<h2 class="text-2xl font-bold mb-6">

<i class="fa-solid fa-copyright text-primary mr-2"></i>

Footer

</h2>

<div class="grid lg:grid-cols-2 gap-8">

    <div>

        <label class="block font-bold text-lg mb-3">

            <i class="fa-solid fa-copyright text-primary mr-2"></i>

            Footer Copyright

        </label>

        <textarea

            name="footer"

            rows="6"

            placeholder="© 2026 Luhur Sutekno. All Rights Reserved."

            class="w-full rounded-3xl border border-slate-200 p-5 resize-none focus:ring-4 focus:ring-primary/20">

<?= htmlspecialchars($setting['footer']); ?>

</textarea>

        <p class="text-sm text-slate-500 mt-3">

            Teks ini akan tampil pada bagian footer website.

        </p>

    </div>

    <div>

        <div class="rounded-3xl bg-slate-50 border border-slate-200 p-8 h-full">

            <h3 class="font-bold text-lg mb-4">

                Preview

            </h3>

            <div class="rounded-2xl bg-slate-900 text-white p-8">

                <p>

                    <?= htmlspecialchars($setting['footer']); ?>

                </p>

            </div>

        </div>

    </div>

</div>

</div>

<!-- ===================================================== -->
<!-- BUTTON -->
<!-- ===================================================== -->

<div class="sticky bottom-5 z-20 flex justify-end">

    <button

        id="saveSettings"

        type="submit"

        class="inline-flex items-center gap-4 rounded-3xl bg-primary px-10 py-5 text-white font-bold shadow-xl hover:scale-105 transition-all duration-300">

        <i class="fa-solid fa-floppy-disk text-xl"></i>

        <span>

            Simpan Perubahan

        </span>

    </button>

</div>

</form>

<?php if(isset($_SESSION['success'])): ?>

<script>

document.addEventListener("DOMContentLoaded",function(){

Swal.fire({

icon:"success",

title:"Berhasil",

text:"<?= $_SESSION['success']; ?>",

confirmButtonColor:"#2563EB",

timer:2500,

showConfirmButton:false

});

});

</script>

<?php unset($_SESSION['success']); ?>

<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>

<script>

document.addEventListener("DOMContentLoaded",function(){

Swal.fire({

icon:"error",

title:"Oops...",

text:"<?= $_SESSION['error']; ?>",

confirmButtonColor:"#EF4444"

});

});

</script>

<?php unset($_SESSION['error']); ?>

<?php endif; ?>

<script>

/* =====================================================
   PREVIEW IMAGE
===================================================== */

function previewImage(inputId, previewId){

const input=document.getElementById(inputId);

const preview=document.getElementById(previewId);

if(!input || !preview) return;

input.addEventListener("change",function(){

if(!this.files.length) return;

const reader=new FileReader();

reader.onload=function(e){

preview.src=e.target.result;

preview.classList.remove("hidden");

}

reader.readAsDataURL(this.files[0]);

});

}

previewImage("logo","logoPreview");
previewImage("profile_photo","profilePreview");
previewImage("favicon","faviconPreview");

/* =====================================================
   COLOR PICKER
===================================================== */

document.querySelectorAll('input[type="color"]').forEach(function(color){

const text=color.parentElement.querySelector('input[type="text"]');

if(!text) return;

color.addEventListener("input",function(){

text.value=this.value;

});

});

</script>

<?php include "../layouts/footer.php"; ?>