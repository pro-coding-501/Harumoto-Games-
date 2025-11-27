<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header('Location: support_list.php');
    exit;
}

$id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// 내 글이 맞는지 확인하면서 가져오기
$sql = "SELECT subject, content, response, regdate FROM support WHERE id = ? AND member_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $subject, $content, $response, $regdate);

if (!mysqli_stmt_fetch($stmt)) {
    echo "<script>alert('존재하지 않거나 본인의 글이 아닙니다.'); location.href='support_list.php';</script>";
    exit;
}
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title>문의 상세 - Harumoto Games</title>
<link rel="stylesheet" href="style.css">
<style>
    .view-box { background: #1d1d1d; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #333; }
    .response-box { background: #223344; padding: 20px; border-radius: 8px; border: 2px solid #4a90e2; }
    .date { color: #888; font-size: 12px; margin-bottom: 10px; display: block; }
</style>
</head>
<body>
    <div class="container">
        <h1>Q. <?=htmlspecialchars($subject)?></h1>
        <span class="date">작성일: <?=$regdate?></span>

        <div class="view-box">
            <?=nl2br(htmlspecialchars($content))?>
        </div>

        <?php if($response): ?>
            <div class="response-box">
                <h3>📢 Harumoto 답변</h3>
                <p><?=nl2br(htmlspecialchars($response))?></p>
            </div>
        <?php else: ?>
            <div style="padding:20px; border:1px dashed #666; text-align:center; color:#999;">
                아직 답변이 등록되지 않았습니다. 조금만 기다려주세요! 🙇‍♂️
            </div>
        <?php endif; ?>

        <div style="margin-top:20px;">
            <a href="support_list.php"><button class="secondary">목록으로</button></a>
        </div>
    </div>
</body>
</html>