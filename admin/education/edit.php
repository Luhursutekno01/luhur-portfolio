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
FROM education
WHERE id=?
");

$stmt->execute([$id]);

$education = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$education) {

    $_SESSION['error'] = "Data pendidikan tidak ditemukan.";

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

Edit Pendidikan

</h1>

<p class="text-slate-500 mt-2">

Perbarui data pendidikan.

</p>

</div>

<a
href="<?= BASE_URL ?>admin/education/"
class="px-6 py-3 rounded-2xl border border-slate-300 hover:bg-slate-100 transition">

<i class="fa-solid fa-arrow-left mr-2"></i>

Kembali

</a>

</div>

<form
action="<?= BASE_URL ?>admin/education/update.php"
method="POST"
enctype="multipart/form-data"
class="grid lg:grid-cols-3 gap-8"
novalidate>

<input
type="hidden"
name="id"
value="<?= $education['id']; ?>">

<input
type="hidden"
name="old_logo"
value="<?= htmlspecialchars($education['logo']); ?>">

<!-- LEFT -->

<div>

<div class="glass-card rounded-3xl p-6 sticky top-28">

<h2 class="text-xl font-bold mb-6">

Logo Sekolah

</h2>

<label for="thumbnail" class="group cursor-pointer block">

<div class="border-2 border-dashed border-slate-300 rounded-3xl p-10 text-center hover:border-primary hover:bg-primary/5 transition">

<?php if(!empty($education['logo'])): ?>

<div id="previewContainer">

<img
id="previewImage"
src="<?= BASE_URL ?>uploads/education/logo/<?= htmlspecialchars($education['logo']); ?>"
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

<i class="fa-solid fa-school text-5xl text-primary"></i>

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
class="<?= empty($education['logo']) ? 'hidden' : '' ?> mt-5 w-full rounded-2xl bg-red-500 py-3 text-white">

<i class="fa-solid fa-trash mr-2"></i>

Hapus Logo

</button>

</div>

</div>

<!-- RIGHT -->

<div class="lg:col-span-2">

<div class="glass-card rounded-3xl p-8 space-y-6">

<h2 class="text-2xl font-bold">

Informasi Pendidikan

</h2>

<div>

<label class="block font-semibold mb-2">

Nama Sekolah

</label>

<input
type="text"
name="sekolah"
required
value="<?= htmlspecialchars($education['sekolah']); ?>"
class="w-full rounded-2xl border border-slate-200 p-4">

</div>

<div>

<label class="block font-semibold mb-2">

Jurusan

</label>

<input
type="text"
name="jurusan"
value="<?= htmlspecialchars($education['jurusan']); ?>"
class="w-full rounded-2xl border border-slate-200 p-4">

</div>

<div class="grid md:grid-cols-2 gap-6">

<div>

<label class="block font-semibold mb-2">

Jenjang

</label>

<select
name="jenjang"
class="w-full rounded-2xl border border-slate-200 p-4">

<?php

$jenjangs=["SD","SMP","SMA / SMK","D3","D4","S1","S2","S3"];

foreach($jenjangs as $j):

?>

<option
value="<?= $j ?>"
<?= $education['jenjang']==$j ? 'selected' : '' ?>>

<?= $j ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div>

<label class="block font-semibold mb-2">

Lokasi

</label>

<input
type="text"
name="lokasi"
value="<?= htmlspecialchars($education['lokasi']); ?>"
class="w-full rounded-2xl border border-slate-200 p-4">

</div>

</div>

<div class="grid md:grid-cols-2 gap-6">

<div>

<label class="block font-semibold mb-2">

Tahun Mulai

</label>

<input
type="number"
name="mulai"
value="<?= $education['mulai']; ?>"
class="w-full rounded-2xl border border-slate-200 p-4">

</div>

<div>

<label class="block font-semibold mb-2">

Tahun Selesai

</label>

<input
type="number"
name="selesai"
value="<?= $education['selesai']; ?>"
class="w-full rounded-2xl border border-slate-200 p-4">

</div>

</div>

<div>

<label class="block font-semibold mb-2">

Deskripsi

</label>

<textarea
name="deskripsi"
rows="6"
class="w-full rounded-2xl border border-slate-200 p-4 resize-none"><?= htmlspecialchars($education['deskripsi']); ?></textarea>

</div>

<button
type="submit"
class="w-full rounded-2xl bg-primary py-4 text-white font-semibold hover:bg-primary-700 transition">

<i class="fa-solid fa-floppy-disk mr-2"></i>

Update Pendidikan

</button>

</div>

</div>

</form>

</main>

<?php include "../layouts/footer.php"; ?>