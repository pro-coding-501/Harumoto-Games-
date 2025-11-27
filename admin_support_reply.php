<?php
session_start();
require 'db.php';

// 관리자 체크
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// ID 없으면 목록으로
if(!isset($_GET['id'])){
    header('Location: admin_support_list.php');
    exit;
}

$id = (int)$_GET['id'];

// 답변 등록(POST) 처리
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $response = $_POST['response'];
    
    // 기존 데이터에 답변(response) 컬럼만 업데이트
    $sql = "UPDATE support SET response = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $response, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo "<script>alert('답변이 등록되었습니다.'); location.href='admin_support_list.php';</script>";
    exit;
}

// 문의 내용 가져오기
$sql = "SELECT s.subject, s.content, s.response, s.regdate, m.username, m.userid 
        FROM support s 
        LEFT JOIN members m ON s.member_id = m.id 
        WHERE s.id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $subject, $content, $resp_db, $regdate, $username, $userid);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title>답변 작성 - 관리자</title>
<link rel="stylesheet" href="style.css">
<style>
    .q-box { background: #333; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
    .info { font-size: 13px; color: #aaa; margin-bottom: 10px; border-bottom: 1px solid #555; padding-bottom: 5px; }
    textarea { width: 100%; height: 150px; padding: 10px; background: #fff; color: #000; font-family: sans-serif; }
</style>
</head>
<body>
<div class="container">
    <h1>💬 답변 작성</h1>

    <div class="q-box">
        <div class="info">
            작성자: <strong><?=htmlspecialchars($username)?></strong> (<?=htmlspecialchars($userid)?>) | 
            날짜: <?=$regdate?>
        </div>
        <h3 style="margin-top:0;">Q. <?=htmlspecialchars($subject)?></h3>
        <p><?=nl2br(htmlspecialchars($content))?></p>
    </div>

    <form method="post">
        <h3>A. 관리자 답변</h3>
        <textarea name="response" required placeholder="여기에 답변을 입력하세요..."><?=htmlspecialchars($resp_db)?></textarea>
        <p class="small">* 이미 답변이 있다면 수정됩니다.</p>
        
        <div style="margin-top:15px;">
            <button type="submit" class="primary">답변 등록 완료</button>
            <a href="admin_support_list.php"><button type="button" class="secondary">취소</button></a>
        </div>
    </form>
</div>
</body>
</html>