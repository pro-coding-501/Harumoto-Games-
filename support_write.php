<?php
session_start();
require 'db.php';

// 로그인 체크
if (!isset($_SESSION['user_id'])) {
    header('Location: login_index.php');
    exit;
}

// 폼이 제출되었을 때 처리
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $subject = $_POST['subject'];
    $content = $_POST['content'];

    if($subject && $content){
        $sql = "INSERT INTO support (member_id, subject, content) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "iss", $user_id, $subject, $content);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        
        echo "<script>alert('문의가 접수되었습니다.'); location.href='support_list.php';</script>";
        exit;
    } else {
        echo "<script>alert('제목과 내용을 모두 입력해주세요.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title>문의 작성 - Harumoto Games</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📝 문의 작성</h1>
        <form method="post">
            <label>제목</label><br>
            <input type="text" name="subject" style="width:100%; padding:10px; margin-bottom:15px;" required><br>
            
            <label>내용</label><br>
            <textarea name="content" style="width:100%; height:200px; padding:10px; margin-bottom:15px;" required></textarea><br>
            
            <button type="submit" class="primary">접수하기</button>
            <a href="support_list.php"><button type="button" class="secondary">취소</button></a>
        </form>
    </div>
</body>
</html>