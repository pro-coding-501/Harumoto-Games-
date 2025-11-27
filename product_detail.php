<?php
// product_detail.php
session_start();
require 'db.php';

if(!isset($_GET['id'])) {
    header('Location: products.php');
    exit;
}

$id = (int)$_GET['id'];
$sql = "SELECT name, description, price, image FROM products WHERE id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $name, $description, $price, $image);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title><?=htmlspecialchars($name)?> - Harumoto Games</title>
<link rel="stylesheet" href="style.css">
<style>
.container { max-width:800px; margin:30px auto; }
img { max-width:100%; border-radius:12px; }
</style>
</head>
<body>
<div class="container">
    <h1>🎮 <?=htmlspecialchars($name)?></h1>
    <img src="images/<?=htmlspecialchars($image)?>" alt="<?=htmlspecialchars($name)?>">
    <p><strong>가격:</strong> <?=number_format($price)?>원</p>
    <p><strong>설명:</strong> <?=htmlspecialchars($description)?></p>
    <p><a href="products.php"><button>목록으로 돌아가기</button></a></p>
</div>
</body>
</html>
