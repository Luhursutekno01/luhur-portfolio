<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

include "../layouts/header.php";
include "../layouts/sidebar.php";
include "../layouts/navbar.php";

$sql = "
SELECT *
FROM experience
ORDER BY mulai DESC, id DESC
";

$stmt = $pdo->query($sql);
$experiences = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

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

<main class="mt-20 lg:ml-72 p-5 lg:p-8">

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-8">

<div>

<h1 class="text-4xl font-black text-slate-800">

Experience

</h1>

<p class="text-slate-500 mt-2">

Kelola pengalaman kerja Anda.

</p>

</div>

<a
href="<?= BASE_URL ?>admin/experience/create.php"
class="inline-flex items-center gap-3 rounded-2xl bg-primary px-6 py-4 text-white font-semibold shadow-lg hover:scale-105 transition">

<i class="fa-solid fa-plus"></i>

Tambah Experience

</a>

</div>

<div class="glass-card rounded-3xl overflow-hidden">

<div class="overflow-x-auto">

<table class="min-w-full">

<thead class="bg-slate-100">

<tr>

<th class="p-5 text-left">No</th>

<th class="text-left">Logo</th>

<th class="text-left">Perusahaan</th>

<th class="text-left">Jabatan</th>

<th class="text-left">Lokasi</th>

<th class="text-left">Periode</th>

<th class="text-left">Status</th>

<th class="text-center">Aksi</th>

</tr>

</thead>

<tbody>

<?php if(count($experiences)>0): ?>

<?php $no=1; ?>

<?php foreach($experiences as $row): ?>

<tr class="border-b border-slate-100 hover:bg-slate-50">

<td class="p-5">

<?= $no++; ?>

</td>

<td class="p-5">

<?php if(!empty($row['logo'])): ?>

<img
src="<?= BASE_URL ?>uploads/experience/thumbnail/<?= htmlspecialchars($row['logo']); ?>"
class="w-16 h-16 rounded-xl object-cover">

<?php else: ?>

<div class="w-16 h-16 rounded-xl bg-slate-200 flex items-center justify-center">

<i class="fa-solid fa-building text-slate-500 text-xl"></i>

</div>

<?php endif; ?>

</td>

<td class="font-semibold">

<?= htmlspecialchars($row['perusahaan']); ?>

</td>

<td>

<?= htmlspecialchars($row['jabatan']); ?>

</td>

<td>

<?= htmlspecialchars($row['lokasi']); ?>

</td>

<td>

<?= date("M Y",strtotime($row['mulai'])); ?>

-

<?= $row['masih_bekerja'] ? "Sekarang" : date("M Y",strtotime($row['selesai'])); ?>

</td>

<td>

<?php if($row['masih_bekerja']): ?>

<span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-600">

Aktif

</span>

<?php else: ?>

<span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600">

Selesai

</span>

<?php endif; ?>

</td>

<td>

<div class="flex justify-center gap-2">

<a
href="<?= BASE_URL ?>admin/experience/edit.php?id=<?= $row['id']; ?>"
class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center hover:bg-amber-500 hover:text-white transition">

<i class="fa-solid fa-pen"></i>

</a>

<a
href="<?= BASE_URL ?>admin/experience/delete.php?id=<?= $row['id']; ?>"
class="btn-delete w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-500 hover:text-white transition"
data-title="<?= htmlspecialchars($row['perusahaan']); ?>">

<i class="fa-solid fa-trash"></i>

</a>

</div>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="8" class="py-16 text-center">

<h3 class="text-2xl font-bold">

Belum Ada Experience

</h3>

<p class="text-slate-500 mt-2">

Silakan tambahkan pengalaman kerja pertama.

</p>

<a
href="<?= BASE_URL ?>admin/experience/create.php"
class="inline-flex mt-6 items-center gap-2 rounded-2xl bg-primary px-6 py-3 text-white">

<i class="fa-solid fa-plus"></i>

Tambah Experience

</a>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</main>

<?php include "../layouts/footer.php"; ?>