<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){

    header("Location:index.php");
    exit;

}

$id=(int)$_GET['id'];

$sql="SELECT

articles.*,
blog_categories.nama AS kategori

FROM articles

LEFT JOIN blog_categories
ON blog_categories.id=articles.category_id

WHERE articles.id=?";

$stmt=$pdo->prepare($sql);

$stmt->execute([$id]);

$article=$stmt->fetch(PDO::FETCH_ASSOC);

if(!$article){

    $_SESSION['error']="Artikel tidak ditemukan.";

    header("Location:index.php");
    exit;

}

include "../layouts/header.php";
include "../layouts/sidebar.php";
include "../layouts/navbar.php";

?>

<main class="mt-20 lg:ml-72 p-5 lg:p-8">

<div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-5 mb-8">

<div>

<h1 class="text-4xl font-black text-slate-800">

Detail Artikel

</h1>

<p class="text-slate-500 mt-2">

Informasi lengkap artikel.

</p>

</div>

<a
href="<?= BASE_URL ?>admin/articles/"
class="px-6 py-3 rounded-2xl border border-slate-300 hover:bg-slate-100 transition">

<i class="fa-solid fa-arrow-left mr-2"></i>

Kembali

</a>

</div>

<div class="grid lg:grid-cols-3 gap-8">

<!-- Thumbnail -->

<div>

<div class="glass-card rounded-3xl p-6 sticky top-28">

<?php if(!empty($article['thumbnail'])): ?>

<img
src="<?= BASE_URL ?>uploads/articles/thumbnail/<?= htmlspecialchars($article['thumbnail']); ?>"
class="w-full h-72 object-cover rounded-2xl">

<?php else: ?>

<img
src="<?= BASE_URL ?>assets/img/no-image.png"
class="w-full h-72 object-cover rounded-2xl">

<?php endif; ?>

</div>

</div>

<!-- Detail -->

<div class="lg:col-span-2">

<div class="glass-card rounded-3xl p-8">

<div class="grid md:grid-cols-2 gap-6">

<div>

<label class="font-semibold text-slate-500">

Judul

</label>

<p class="mt-2 text-lg font-bold">

<?= htmlspecialchars($article['judul']); ?>

</p>

</div>

<div>

<label class="font-semibold text-slate-500">

Kategori

</label>

<p class="mt-2">

<?= htmlspecialchars($article['kategori']); ?>

</p>

</div>

<div>

<label class="font-semibold text-slate-500">

Author

</label>

<p class="mt-2">

<?= htmlspecialchars($article['author']); ?>

</p>

</div>

<div>

<label class="font-semibold text-slate-500">

Views

</label>

<p class="mt-2">

<?= number_format($article['views']); ?>

</p>

</div>

<div>

<label class="font-semibold text-slate-500">

Status

</label>

<p class="mt-2">

<?php if($article['status']=="publish"): ?>

<span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-600">

Publish

</span>

<?php else: ?>

<span class="px-3 py-1 rounded-full bg-amber-100 text-amber-600">

Draft

</span>

<?php endif; ?>

</p>

</div>

<div>

<label class="font-semibold text-slate-500">

Tags

</label>

<p class="mt-2">

<?= htmlspecialchars($article['tags']); ?>

</p>

</div>

</div>

<hr class="my-8">

<div>

<label class="font-semibold text-slate-500">

SEO Title

</label>

<p class="mt-2">

<?= htmlspecialchars($article['seo_title']); ?>

</p>

</div>

<div class="mt-6">

<label class="font-semibold text-slate-500">

SEO Description

</label>

<p class="mt-2">

<?= nl2br(htmlspecialchars($article['seo_description'])); ?>

</p>

</div>

<div class="mt-8">

<label class="font-semibold text-slate-500">

Isi Artikel

</label>

<div class="prose max-w-none mt-4">

<?= nl2br(htmlspecialchars($article['content'])); ?>

</div>

</div>

<div class="mt-10 flex gap-3">

<a
href="<?= BASE_URL ?>admin/articles/edit.php?id=<?= $article['id']; ?>"
class="px-6 py-3 rounded-2xl bg-amber-500 text-white hover:bg-amber-600 transition">

<i class="fa-solid fa-pen mr-2"></i>

Edit

</a>

<a
href="<?= BASE_URL ?>admin/articles/delete.php?id=<?= $article['id']; ?>"
class="btn-delete px-6 py-3 rounded-2xl bg-red-500 text-white hover:bg-red-600 transition"
data-title="<?= htmlspecialchars($article['judul']); ?>">

<i class="fa-solid fa-trash mr-2"></i>

Hapus

</a>

</div>

</div>

</div>

</div>

</main>

<?php include "../layouts/footer.php"; ?>