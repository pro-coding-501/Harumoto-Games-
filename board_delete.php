<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    echo "<script>alert('잘못된 접근이거나 권한이 없습니다.'); location.href='board_list.php';</script>";
    exit;
}

$board_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// 1. 게시글의 소유자 확인
$sql_check = "SELECT member_id FROM board WHERE id = ?";
$stmt_check = mysqli_prepare($conn, $sql_check);
mysqli_stmt_bind_param($stmt_check, "i", $board_id);
mysqli_stmt_execute($stmt_check);
mysqli_stmt_bind_result($stmt_check, $post_owner_id);
mysqli_stmt_fetch($stmt_check);
mysqli_stmt_close($stmt_check);

// 2. 소유자이거나 관리자(추후 구현)일 경우에만 삭제 진행
if ($post_owner_id == $user_id) {
    $sql_delete = "DELETE FROM board WHERE id = ?";
    $stmt_delete = mysqli_prepare($conn, $sql_delete);
    mysqli_stmt_bind_param($stmt_delete, "i", $board_id);
    
    if (mysqli_stmt_execute($stmt_delete)) {
        echo "<script>alert('게시글이 삭제되었습니다.'); location.href='board_list.php';</script>";
    } else {
        echo "<script>alert('게시글 삭제에 실패했습니다.'); location.href='board_view.php?id=$board_id';</script>";
    }
    mysqli_stmt_close($stmt_delete);
} else {
    echo "<script>alert('삭제 권한이 없습니다.'); location.href='board_list.php';</script>";
}
?>