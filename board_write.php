<?php
session_start();
// 로그인 안 했으면 쫓아냄
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요한 서비스입니다.'); location.href='login_index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title>글 작성 - Harumoto Games</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1 style="margin-top:40px; text-align:center;">글 작성</h1>
        <form action="board_write_ok.php" method="post" style="max-width:800px; margin:30px auto; padding:20px; background:#222; border-radius:8px;">
            <label style="display:block; margin-bottom:5px;">제목</label>
            <input type="text" name="title" style="width:100%; padding:10px; margin-bottom:20px; background:#111; color:#fff; border:1px solid #444; box-sizing:border-box;" required>
            
            <label style="display:block; margin-bottom:5px;">내용</label>
            <textarea name="content" style="width:100%; height:300px; padding:10px; margin-bottom:20px; background:#111; color:#fff; border:1px solid #444; box-sizing:border-box;" required></textarea>
            
            <button type="submit" class="primary">등록하기</button>
            <a href="board_list.php"><button type="button" class="secondary">목록으로</button></a>
        </form>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>