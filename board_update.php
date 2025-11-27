<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='board_list.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $board_id = (int)$_POST['id']; // Hidden 필드로 받은 게시글 ID
    $user_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    if (empty($title) || empty($content)) {
        echo "<script>alert('제목과 내용을 모두 입력해주세요.'); history.back();</script>";
        exit;
    }

    // 1. 게시글의 소유자 확인 (보안 강화)
    $sql_check = "SELECT member_id FROM board WHERE id = ?";
    $stmt_check = mysqli_prepare($conn, $sql_check);
    mysqli_stmt_bind_param($stmt_check, "i", $board_id);
    mysqli_stmt_execute($stmt_check);
    mysqli_stmt_bind_result($stmt_check, $post_owner_id);
    mysqli_stmt_fetch($stmt_check);
    mysqli_stmt_close($stmt_check);

    if ($post_owner_id != $user_id) {
        echo "<script>alert('수정 권한이 없습니다.'); location.href='board_view.php?id=$board_id';</script>";
        exit;
    }

    // 2. 소유자가 맞으면 내용 업데이트
    $sql_update = "UPDATE board SET title = ?, content = ? WHERE id = ? AND member_id = ?";
    $stmt_update = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "ssii", $title, $content, $board_id, $user_id);
    
    if (mysqli_stmt_execute($stmt_update)) {
        echo "<script>alert('게시글이 수정되었습니다.'); location.href='board_view.php?id=$board_id';</script>";
    } else {
        echo "<script>alert('게시글 수정에 실패했습니다: " . mysqli_error($conn) . "'); history.back();</script>";
    }
    mysqli_stmt_close($stmt_update);

} else {
    header('Location: board_list.php');
}
?>