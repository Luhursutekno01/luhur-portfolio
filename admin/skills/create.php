<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

include "../layouts/header.php";
include "../layouts/sidebar.php";
include "../layouts/navbar.php";

?>

<main class="mt-20 lg:ml-72 p-5 lg:p-8">

<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

<div>

<h1 class="text-4xl font-black text-slate-800">

Tambah Skill

</h1>

<p class="text-slate-500 mt-2">

Tambahkan skill baru ke portfolio Anda.

</p>

</div>

<a
href="<?= BASE_URL ?>admin/skills/"
class="px-6 py-3 rounded-2xl border border-slate-300 hover:bg-slate-100 transition">

<i class="fa-solid fa-arrow-left mr-2"></i>

Kembali

</a>

</div>

<form
action="<?= BASE_URL ?>admin/skills/store.php"
method="POST"
class="max-w-3xl">

<div class="glass-card rounded-3xl p-8 space-y-6">

<h2 class="text-2xl font-bold">

Informasi Skill

</h2>

<div>

<label class="block font-semibold mb-2">

Nama Skill

</label>

<input
type="text"
name="nama"
required
placeholder="Contoh : PHP"
class="w-full rounded-2xl border border-slate-200 p-4 outline-none focus:ring-2 focus:ring-primary">

</div>

<div>

<label class="block font-semibold mb-2">

Icon FontAwesome

</label>

<input
type="text"
name="icon"
required
placeholder="fa-brands fa-php"
class="w-full rounded-2xl border border-slate-200 p-4">

<p class="text-sm text-slate-500 mt-2">

Contoh:
fa-brands fa-html5,
fa-brands fa-css3-alt,
fa-brands fa-js,
fa-brands fa-php

</p>

</div>

<div class="grid md:grid-cols-2 gap-6">

<div>

<label class="block font-semibold mb-2">

Level

</label>

<select
name="level"
class="w-full rounded-2xl border border-slate-200 p-4">

<option value="Beginner">Beginner</option>

<option value="Intermediate">Intermediate</option>

<option value="Advanced">Advanced</option>

<option value="Expert">Expert</option>

</select>

</div>

<div>

<label class="block font-semibold mb-2">

Persentase

</label>

<input
type="number"
name="percentage"
min="0"
max="100"
value="80"
class="w-full rounded-2xl border border-slate-200 p-4">

</div>

</div>

<div class="grid md:grid-cols-2 gap-6">

<div>

<label class="block font-semibold mb-2">

Warna

</label>

<input
type="color"
name="color"
value="#2563EB"
class="w-full h-14 rounded-xl border border-slate-200">

</div>

<div>

<label class="block font-semibold mb-2">

Urutan

</label>

<input
type="number"
name="sort_order"
value="0"
class="w-full rounded-2xl border border-slate-200 p-4">

</div>

</div>

<div>

<label class="block font-semibold mb-2">

Status

</label>

<select
name="status"
class="w-full rounded-2xl border border-slate-200 p-4">

<option value="1">Tampil</option>

<option value="0">Sembunyikan</option>

</select>

</div>

<button
type="submit"
class="w-full rounded-2xl bg-primary py-4 text-white font-semibold hover:bg-primary-700 transition">

<i class="fa-solid fa-floppy-disk mr-2"></i>

Simpan Skill

</button>

</div>

</form>

</main>

<?php include "../layouts/footer.php"; ?>