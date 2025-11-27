<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='board_list.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $member_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    if (empty($title) || empty($content)) {
        echo "<script>alert('제목과 내용을 모두 입력해주세요.'); history.back();</script>";
        exit;
    }

    $sql = "INSERT INTO board (member_id, title, content) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iss", $member_id, $title, $content);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('게시글이 등록되었습니다.'); location.href='board_list.php';</script>";
    } else {
        echo "<script>alert('게시글 등록에 실패했습니다: " . mysqli_error($conn) . "'); history.back();</script>";
    }
    mysqli_stmt_close($stmt);
} else {
    header('Location: board_list.php');
}
?>