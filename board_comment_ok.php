<?php
session_start();
require 'db.php';

// 1. 로그인 확인 (비회원은 댓글 등록 불가)
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요한 서비스입니다.'); history.back();</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $board_id = (int)$_POST['board_id']; // Hidden 필드로 받은 게시글 ID
    $member_id = $_SESSION['user_id'];
    $content = $_POST['content'];

    if (empty($content) || empty($board_id)) {
        echo "<script>alert('내용이 없거나 잘못된 접근입니다.'); history.back();</script>";
        exit;
    }

    // 2. 댓글 DB 삽입
    $sql = "INSERT INTO board_comment (board_id, member_id, content) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iis", $board_id, $member_id, $content);
    
    if (mysqli_stmt_execute($stmt)) {
        // 성공 시 게시글 상세 페이지로 리다이렉트
        header("Location: board_view.php?id=$board_id");
        exit;
    } else {
        echo "<script>alert('댓글 등록에 실패했습니다: " . mysqli_error($conn) . "'); history.back();</script>";
    }
    mysqli_stmt_close($stmt);
} else {
    // POST 요청이 아니면 목록으로 리다이렉트
    header('Location: board_list.php');
}
?>