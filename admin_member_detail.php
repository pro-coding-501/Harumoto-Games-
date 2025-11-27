<?php
session_start();
require 'db.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT id, username, userid, email, regdate FROM members WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $id_db, $username, $userid, $email, $regdate);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title>회원 상세보기</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>회원 상세 정보</h1>
    <p><strong>ID:</strong> <?=$id_db?></p>
    <p><strong>이름:</strong> <?=htmlspecialchars($username)?></p>
    <p><strong>아이디:</strong> <?=htmlspecialchars($userid)?></p>
    <p><strong>이메일:</strong> <?=htmlspecialchars($email)?></p>
    <p><strong>가입일:</strong> <?=$regdate?></p>

    <div style="margin-top:20px;">
        <a href="admin_members.php"><button class="secondary">목록으로</button></a>
        <a href="admin_dashboard.php"><button class="secondary">대시보드로</button></a>
        <a href="admin_logout.php"><button class="secondary">로그아웃</button></a>
    </div>
</div>
</body>
</html>
