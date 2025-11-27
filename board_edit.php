<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    echo "<script>alert('잘못된 접근이거나 권한이 없습니다.'); location.href='board_list.php';</script>";
    exit;
}

$board_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// 1. 게시글 정보와 소유자 ID를 가져옵니다.
$sql = "SELECT title, content, member_id FROM board WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $board_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$post) {
    echo "<script>alert('게시글이 존재하지 않습니다.'); location.href='board_list.php';</script>";
    exit;
}

// 2. 로그인된 사용자가 게시글의 작성자인지 확인합니다.
if ($post['member_id'] != $user_id) {
    echo "<script>alert('수정 권한이 없습니다.'); location.href='board_view.php?id=$board_id';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title>글 수정 - Harumoto Games</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1 style="margin-top:40px; text-align:center;">글 수정</h1>
        <form action="board_update.php" method="post" style="max-width:800px; margin:30px auto; padding:20px; background:#222; border-radius:8px;">
            <input type="hidden" name="id" value="<?=$board_id?>">
            
            <label style="display:block; margin-bottom:5px;">제목</label>
            <input type="text" name="title" value="<?=htmlspecialchars($post['title'])?>" 
                   style="width:100%; padding:10px; margin-bottom:20px; background:#111; color:#fff; border:1px solid #444; box-sizing:border-box;" required>
            
            <label style="display:block; margin-bottom:5px;">내용</label>
            <textarea name="content" 
                      style="width:100%; height:300px; padding:10px; margin-bottom:20px; background:#111; color:#fff; border:1px solid #444; box-sizing:border-box;" 
                      required><?=htmlspecialchars($post['content'])?></textarea>
            
            <button type="submit" class="primary">수정 완료</button>
            <a href="board_view.php?id=<?=$board_id?>"><button type="button" class="secondary">취소</button></a>
        </form>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>