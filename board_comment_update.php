<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='board_list.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment_id = (int)$_POST['comment_id']; // Hidden 필드로 받은 댓글 ID
    $board_id = (int)$_POST['board_id'];     // Hidden 필드로 받은 게시글 ID
    $user_id = $_SESSION['user_id'];
    $content = $_POST['content'];

    if (empty($content) || empty($comment_id)) {
        echo "<script>alert('내용이 없거나 잘못된 접근입니다.'); history.back();</script>";
        exit;
    }

    // 1. 댓글의 소유자 확인 (보안 강화)
    $sql_check = "SELECT member_id FROM board_comment WHERE id = ?";
    $stmt_check = mysqli_prepare($conn, $sql_check);
    mysqli_stmt_bind_param($stmt_check, "i", $comment_id);
    mysqli_stmt_execute($stmt_check);
    mysqli_stmt_bind_result($stmt_check, $comment_owner_id);
    mysqli_stmt_fetch($stmt_check);
    mysqli_stmt_close($stmt_check);

    if ($comment_owner_id != $user_id) {
        echo "<script>alert('수정 권한이 없습니다.'); location.href='board_view.php?id=$board_id';</script>";
        exit;
    }

    // 2. 소유자가 맞으면 내용 업데이트
    $sql_update = "UPDATE board_comment SET content = ? WHERE id = ? AND member_id = ?";
    $stmt_update = mysqli_prepare($conn, $sql_update);
    // 데이터 타입: string, integer, integer
    mysqli_stmt_bind_param($stmt_update, "sii", $content, $comment_id, $user_id);
    
    if (mysqli_stmt_execute($stmt_update)) {
        echo "<script>alert('댓글이 수정되었습니다.'); location.href='board_view.php?id=$board_id';</script>";
    } else {
        echo "<script>alert('댓글 수정에 실패했습니다: " . mysqli_error($conn) . "'); history.back();</script>";
    }
    mysqli_stmt_close($stmt_update);

} else {
    header('Location: board_list.php');
}
?>