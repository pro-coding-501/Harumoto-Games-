<?php
session_start();
require 'db.php';

$userid = trim($_POST['userid']);
$userpw = $_POST['userpw'];

// POST 값 확인
if (!$userid || !$userpw) {
    echo "<script>alert('아이디와 비밀번호를 입력하세요.'); history.back();</script>";
    exit;
}

$sql = "SELECT id, username, userpw FROM members WHERE userid = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $userid);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $id_db, $username_db, $hash_db);

if (mysqli_stmt_fetch($stmt)) {
    if (password_verify($userpw, $hash_db)) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id_db;
        $_SESSION['username'] = $username_db;
        mysqli_stmt_close($stmt);
        header('Location: welcome.php');
        exit;
    } else {
        echo "<script>alert('비밀번호가 일치하지 않습니다.'); history.back();</script>";
    }
} else {
    echo "<script>alert('존재하지 않는 아이디입니다.'); history.back();</script>";
}
mysqli_stmt_close($stmt);
?>
