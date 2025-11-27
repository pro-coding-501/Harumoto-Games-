<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['comment_id'])) {
    echo "<script>alert('잘못된 접근이거나 권한이 없습니다.'); history.back();</script>";
    exit;
}

$comment_id = (int)$_GET['comment_id'];
$user_id = $_SESSION['user_id'];

// 1. 댓글 정보와 게시글 ID를 가져오면서 소유자 ID 확인
$sql_check = "SELECT board_id, member_id FROM board_comment WHERE id = ?";
$stmt_check = mysqli_prepare($conn, $sql_check);
mysqli_stmt_bind_param($stmt_check, "i", $comment_id);
mysqli_stmt_execute($stmt_check);
mysqli_stmt_bind_result($stmt_check, $board_id, $comment_owner_id);
mysqli_stmt_fetch($stmt_check);
mysqli_stmt_close($stmt_check);

if (!$board_id) {
    echo "<script>alert('댓글이 존재하지 않습니다.'); history.back();</script>";
    exit;
}

// 2. 소유자이거나 관리자(추후 구현)일 경우에만 삭제 진행
if ($comment_owner_id == $user_id) {
    $sql_delete = "DELETE FROM board_comment WHERE id = ?";
    $stmt_delete = mysqli_prepare($conn, $sql_delete);
    mysqli_stmt_bind_param($stmt_delete, "i", $comment_id);
    
    if (mysqli_stmt_execute($stmt_delete)) {
        // 성공 시 게시글 상세 페이지로 리다이렉트
        header("Location: board_view.php?id=$board_id");
        exit;
    } else {
        echo "<script>alert('댓글 삭제에 실패했습니다.'); history.back();</script>";
    }
    mysqli_stmt_close($stmt_delete);
} else {
    echo "<script>alert('삭제 권한이 없습니다.'); header('Location: board_view.php?id=$board_id');</script>";
}
?>