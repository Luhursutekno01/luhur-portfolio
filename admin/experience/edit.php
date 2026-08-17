<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    header("Location:index.php");
    exit;

}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("
SELECT *
FROM experience
WHERE id=?
");

$stmt->execute([$id]);

$experience = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$experience) {

    $_SESSION['error'] = "Data experience tidak ditemukan.";

    header("Location:index.php");
    exit;

}

include "../layouts/header.php";
include "../layouts/sidebar.php";
include "../layouts/navbar.php";

?>

<main class="mt-20 lg:ml-72 p-5 lg:p-8">

<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

<div>

<h1 class="text-4xl font-black text-slate-800">

Edit Experience

</h1>

<p class="text-slate-500 mt-2">

Perbarui pengalaman kerja.

</p>

</div>

<a
href="<?= BASE_URL ?>admin/experience/"
class="px-6 py-3 rounded-2xl border border-slate-300 hover:bg-slate-100 transition">

<i class="fa-solid fa-arrow-left mr-2"></i>

Kembali

</a>

</div>

<form
action="<?= BASE_URL ?>admin/experience/update.php"
method="POST"
enctype="multipart/form-data"
class="grid lg:grid-cols-3 gap-8"
novalidate>

<input
type="hidden"
name="id"
value="<?= $experience['id']; ?>">

<input
type="hidden"
name="old_logo"
value="<?= htmlspecialchars($experience['logo']); ?>">

<!-- LEFT -->

<div>

<div class="glass-card rounded-3xl p-6 sticky top-28">

<h2 class="text-xl font-bold mb-6">

Logo Perusahaan

</h2>

<label for="thumbnail" class="group cursor-pointer block">

<div class="border-2 border-dashed border-slate-300 rounded-3xl p-10 text-center hover:border-primary hover:bg-primary/5 transition">

<?php if(!empty($experience['logo'])): ?>

<div id="previewContainer">

<img
id="previewImage"
src="<?= BASE_URL ?>uploads/experience/thumbnail/<?= htmlspecialchars($experience['logo']); ?>"
class="w-full h-64 object-contain rounded-2xl">

</div>

<div id="uploadPlaceholder" class="hidden">

<?php else: ?>

<div id="previewContainer" class="hidden">

<img
id="previewImage"
class="w-full h-64 object-contain rounded-2xl">

</div>

<div id="uploadPlaceholder">

<?php endif; ?>

<div class="w-24 h-24 mx-auto rounded-full bg-primary/10 flex items-center justify-center mb-6">

<i class="fa-solid fa-building text-5xl text-primary"></i>

</div>

<h3 class="text-lg font-bold">

Upload Logo

</h3>

<p class="text-slate-500 mt-2">

Klik atau Drag & Drop

</p>

</div>

</div>

</label>

<input
type="file"
name="logo"
id="thumbnail"
accept="image/*"
class="hidden">

<button
type="button"
id="removeImage"
class="<?= empty($experience['logo']) ? 'hidden' : '' ?> mt-5 w-full rounded-2xl bg-red-500 py-3 text-white">

<i class="fa-solid fa-trash mr-2"></i>

Hapus Logo

</button>

</div>

</div>

<!-- RIGHT -->

<div class="lg:col-span-2">

<div class="glass-card rounded-3xl p-8 space-y-6">

<h2 class="text-2xl font-bold">

Informasi Experience

</h2>

<div>

<label class="block font-semibold mb-2">

Perusahaan

</label>

<input
type="text"
name="perusahaan"
value="<?= htmlspecialchars($experience['perusahaan']); ?>"
required
class="w-full rounded-2xl border border-slate-200 p-4">

</div>

<div>

<label class="block font-semibold mb-2">

Jabatan

</label>

<input
type="text"
name="jabatan"
value="<?= htmlspecialchars($experience['jabatan']); ?>"
required
class="w-full rounded-2xl border border-slate-200 p-4">

</div>

<div>

<label class="block font-semibold mb-2">

Lokasi

</label>

<input
type="text"
name="lokasi"
value="<?= htmlspecialchars($experience['lokasi']); ?>"
class="w-full rounded-2xl border border-slate-200 p-4">

</div>

<div class="grid md:grid-cols-2 gap-6">

<div>

<label class="block font-semibold mb-2">

Tanggal Mulai

</label>

<input
type="date"
name="mulai"
value="<?= $experience['mulai']; ?>"
class="w-full rounded-2xl border border-slate-200 p-4">

</div>

<div>

<label class="block font-semibold mb-2">

Tanggal Selesai

</label>

<input
type="date"
name="selesai"
id="selesai"
value="<?= $experience['selesai']; ?>"
<?= $experience['masih_bekerja'] ? 'disabled' : ''; ?>
class="w-full rounded-2xl border border-slate-200 p-4">

</div>

</div>

<div>

<label class="inline-flex items-center gap-3">

<input
type="checkbox"
id="masih_bekerja"
name="masih_bekerja"
value="1"
<?= $experience['masih_bekerja'] ? 'checked' : ''; ?>>

<span>

Saya masih bekerja di sini

</span>

</label>

</div>

<div>

<label class="block font-semibold mb-2">

Deskripsi

</label>

<textarea
name="deskripsi"
rows="6"
class="w-full rounded-2xl border border-slate-200 p-4 resize-none"><?= htmlspecialchars($experience['deskripsi']); ?></textarea>

</div>

<button
class="w-full rounded-2xl bg-primary py-4 text-white font-semibold">

<i class="fa-solid fa-floppy-disk mr-2"></i>

Update Experience

</button>

</div>

</div>

</form>

</main>

<script>

const checkbox=document.getElementById("masih_bekerja");
const selesai=document.getElementById("selesai");

if(checkbox){

checkbox.addEventListener("change",function(){

if(this.checked){

selesai.value="";
selesai.disabled=true;

}else{

selesai.disabled=false;

}

});

}

</script>

<?php include "../layouts/footer.php"; ?>