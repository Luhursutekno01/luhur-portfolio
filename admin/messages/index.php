<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

include "../layouts/header.php";
include "../layouts/sidebar.php";
include "../layouts/navbar.php";

$sql = "
SELECT *
FROM messages
ORDER BY is_read ASC, created_at DESC
";

$stmt = $pdo->query($sql);

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

Messages

</h1>

<p class="text-slate-500 mt-2">

Daftar pesan yang dikirim melalui website.

</p>

</div>

</div>

<div class="glass-card rounded-3xl overflow-hidden">

<div class="overflow-x-auto">

<table class="min-w-full">

<thead class="bg-slate-100">

<tr>

<th class="p-5 text-left">

No

</th>

<th class="text-left">

Nama

</th>

<th class="text-left">

Email

</th>

<th class="text-left">

Subject

</th>

<th class="text-left">

Status

</th>

<th class="text-left">

Tanggal

</th>

<th class="text-center">

Aksi

</th>

</tr>

</thead>

<tbody>

<?php if(count($messages)>0): ?>

<?php $no=1; ?>

<?php foreach($messages as $row): ?>

<tr class="border-b border-slate-100 hover:bg-slate-50">

<td class="p-5">

<?= $no++; ?>

</td>

<td class="font-semibold">

<?= htmlspecialchars($row['nama']); ?>

</td>

<td>

<?= htmlspecialchars($row['email']); ?>

</td>

<td>

<?= htmlspecialchars($row['subject']); ?>

</td>

<td>

<?php if($row['is_read']): ?>

<span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600">

Sudah Dibaca

</span>

<?php else: ?>

<span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-600">

Baru

</span>

<?php endif; ?>

</td>

<td>

<?= date("d M Y H:i",strtotime($row['created_at'])); ?>

</td>

<td>

<div class="flex justify-center gap-2">

<a

href="<?= BASE_URL ?>admin/messages/view.php?id=<?= $row['id']; ?>"

class="w-10 h-10 rounded-xl bg-cyan-100 text-cyan-600 flex items-center justify-center hover:bg-cyan-500 hover:text-white transition">

<i class="fa-solid fa-eye"></i>

</a>

<a

href="<?= BASE_URL ?>admin/messages/delete.php?id=<?= $row['id']; ?>"

class="btn-delete w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-500 hover:text-white transition"

data-title="<?= htmlspecialchars($row['subject']); ?>">

<i class="fa-solid fa-trash"></i>

</a>

</div>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="7" class="py-16 text-center">

<i class="fa-solid fa-envelope-open-text text-6xl text-slate-300 mb-5"></i>

<h3 class="text-2xl font-bold text-slate-700">

Belum Ada Pesan

</h3>

<p class="text-slate-500 mt-2">

Pesan dari pengunjung akan muncul di sini.

</p>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</main>

<?php include "../layouts/footer.php"; ?>