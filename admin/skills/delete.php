<?php

require_once "../../includes/auth.php";
require_once "../../includes/database.php";

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){

    header("Location:index.php");
    exit;

}

$id=(int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| CEK DATA
|--------------------------------------------------------------------------
*/

$stmt=$pdo->prepare("
SELECT *
FROM skills
WHERE id=?
");

$stmt->execute([$id]);

$skill=$stmt->fetch(PDO::FETCH_ASSOC);

if(!$skill){

    $_SESSION['error']="Skill tidak ditemukan.";

    header("Location:index.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
*/

$stmt=$pdo->prepare("
DELETE FROM skills
WHERE id=?
");

$stmt->execute([$id]);

$_SESSION['success']="Skill berhasil dihapus.";

header("Location:index.php");
exit;