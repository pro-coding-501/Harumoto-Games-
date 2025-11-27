<?php
require 'db.php';
// $db->query 대신 mysqli_query 사용
$sql = "SELECT * FROM products ORDER BY regdate DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<title>Harumoto Games - Products</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'header.php'; ?>

<section class="product-list">
    <h2>HARUMOTO PRODUCTS</h2>
    <p class="sub">레트로 감성과 현대 성능을 모두 담다.</p>

    <div class="product-grid">
        <?php while($p = mysqli_fetch_assoc($result)): ?>
        <div class="product-card">
            <img src="images/<?=$p['image']?>" alt="<?=$p['name']?>">
            <h3><?=$p['name']?></h3>

            <button onclick="location.href='product_detail.php?id=<?=$p['id']?>'">자세히 보기</button>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>