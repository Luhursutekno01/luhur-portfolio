<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    header("Location:index.php");
    exit;

}

$id = (int) $_GET['id'];

/*
|--------------------------------------------------------------------------
| Tandai Sudah Dibaca
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
UPDATE messages
SET is_read=1
WHERE id=?
");

$stmt->execute([$id]);

/*
|--------------------------------------------------------------------------
| Ambil Data
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
SELECT *
FROM messages
WHERE id=?
");

$stmt->execute([$id]);

$message = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$message) {

    $_SESSION['error'] = "Pesan tidak ditemukan.";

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

Detail Pesan

</h1>

<p class="text-slate-500 mt-2">

Informasi lengkap pesan dari pengunjung.

</p>

</div>

<a
href="<?= BASE_URL ?>admin/messages/"
class="px-6 py-3 rounded-2xl border border-slate-300 hover:bg-slate-100 transition">

<i class="fa-solid fa-arrow-left mr-2"></i>

Kembali

</a>

</div>

<div class="glass-card rounded-3xl p-8">

<div class="grid md:grid-cols-2 gap-8">

<div>

<label class="block text-sm text-slate-500 mb-2">

Nama

</label>

<div class="font-semibold text-lg">

<?= htmlspecialchars($message['nama']); ?>

</div>

</div>

<div>

<label class="block text-sm text-slate-500 mb-2">

Email

</label>

<div>

<a
href="mailto:<?= htmlspecialchars($message['email']); ?>"
class="text-primary hover:underline">

<?= htmlspecialchars($message['email']); ?>

</a>

</div>

</div>

<div>

<label class="block text-sm text-slate-500 mb-2">

Subject

</label>

<div>

<?= htmlspecialchars($message['subject']); ?>

</div>

</div>

<div>

<label class="block text-sm text-slate-500 mb-2">

Tanggal

</label>

<div>

<?= date("d F Y H:i",strtotime($message['created_at'])); ?>

</div>

</div>

<div>

<label class="block text-sm text-slate-500 mb-2">

IP Address

</label>

<div>

<?= htmlspecialchars($message['ip_address']); ?>

</div>

</div>

<div>

<label class="block text-sm text-slate-500 mb-2">

Status

</label>

<div>

<span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-600">

Sudah Dibaca

</span>

</div>

</div>

</div>

<hr class="my-8">

<div>

<label class="block text-sm text-slate-500 mb-3">

Isi Pesan

</label>

<div class="rounded-2xl bg-slate-50 border border-slate-200 p-6 leading-8 whitespace-pre-wrap">

<?= htmlspecialchars($message['pesan']); ?>

</div>

</div>

<div class="mt-8 flex gap-3">

<a
href="mailto:<?= htmlspecialchars($message['email']); ?>"
class="px-6 py-3 rounded-2xl bg-primary text-white hover:bg-primary-700 transition">

<i class="fa-solid fa-paper-plane mr-2"></i>

Balas Email

</a>

<a
href="<?= BASE_URL ?>admin/messages/"
class="px-6 py-3 rounded-2xl border border-slate-300 hover:bg-slate-100 transition">

Kembali

</a>

</div>

</div>

</main>

<?php include "../layouts/footer.php"; ?>