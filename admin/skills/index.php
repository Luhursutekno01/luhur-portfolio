<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

include "../layouts/header.php";
include "../layouts/sidebar.php";
include "../layouts/navbar.php";

$sql = "
SELECT *
FROM skills
ORDER BY sort_order ASC, id DESC
";

$stmt = $pdo->query($sql);
$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

Skills

</h1>

<p class="text-slate-500 mt-2">

Kelola skill portfolio Anda.

</p>

</div>

<a
href="<?= BASE_URL ?>admin/skills/create.php"
class="inline-flex items-center gap-3 rounded-2xl bg-primary px-6 py-4 text-white font-semibold shadow-lg hover:scale-105 transition">

<i class="fa-solid fa-plus"></i>

Tambah Skill

</a>

</div>

<div class="glass-card rounded-3xl overflow-hidden">

<div class="overflow-x-auto">

<table class="min-w-full">

<thead class="bg-slate-100">

<tr>

<th class="p-5 text-left">No</th>

<th class="text-left">Icon</th>

<th class="text-left">Skill</th>

<th class="text-left">Level</th>

<th class="text-left">Progress</th>

<th class="text-left">Status</th>

<th class="text-center">Aksi</th>

</tr>

</thead>

<tbody>

<?php if(count($skills)>0): ?>

<?php $no=1; ?>

<?php foreach($skills as $skill): ?>

<tr class="border-b border-slate-100 hover:bg-slate-50">

<td class="p-5">

<?= $no++; ?>

</td>

<td>

<div
class="w-12 h-12 rounded-xl flex items-center justify-center text-white"
style="background:<?= htmlspecialchars($skill['color']); ?>">

<i class="<?= htmlspecialchars($skill['icon']); ?>"></i>

</div>

</td>

<td class="font-semibold">

<?= htmlspecialchars($skill['nama']); ?>

</td>

<td>

<?= htmlspecialchars($skill['level']); ?>

</td>

<td>

<div class="w-40">

<div class="h-3 rounded-full bg-slate-200 overflow-hidden">

<div
class="h-3"
style="width:<?= $skill['percentage']; ?>%;background:<?= htmlspecialchars($skill['color']); ?>">

</div>

</div>

<p class="text-xs mt-1">

<?= $skill['percentage']; ?>%

</p>

</div>

</td>

<td>

<?php if($skill['status']==1): ?>

<span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-600">

Tampil

</span>

<?php else: ?>

<span class="px-3 py-1 rounded-full bg-red-100 text-red-600">

Hidden

</span>

<?php endif; ?>

</td>

<td>

<div class="flex justify-center gap-2">

<a
href="<?= BASE_URL ?>admin/skills/edit.php?id=<?= $skill['id']; ?>"
class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center hover:bg-amber-500 hover:text-white transition">

<i class="fa-solid fa-pen"></i>

</a>

<a
href="<?= BASE_URL ?>admin/skills/delete.php?id=<?= $skill['id']; ?>"
class="btn-delete w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-500 hover:text-white transition"
data-title="<?= htmlspecialchars($skill['nama']); ?>">

<i class="fa-solid fa-trash"></i>

</a>

</div>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="7" class="py-16 text-center">

<h3 class="text-2xl font-bold">

Belum Ada Skill

</h3>

<p class="text-slate-500 mt-2">

Silakan tambahkan skill pertama.

</p>

<a
href="<?= BASE_URL ?>admin/skills/create.php"
class="inline-flex mt-6 items-center gap-2 rounded-2xl bg-primary px-6 py-3 text-white">

<i class="fa-solid fa-plus"></i>

Tambah Skill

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