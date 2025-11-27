<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.html');
    exit;
}

$username = trim($_POST['username']);
$userid = trim($_POST['userid']);
$userpw = $_POST['userpw'];
$email = trim($_POST['email']);

if ($username === '' || $userid === '' || $userpw === '') {
    echo "<script>alert('필수 항목을 모두 입력하세요.'); history.back();</script>";
    exit;
}

// 아이디 중복 체크
$sql = "SELECT id FROM members WHERE userid = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $userid);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if (mysqli_stmt_num_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    echo "<script>alert('이미 사용중인 아이디입니다.'); history.back();</script>";
    exit;
}
mysqli_stmt_close($stmt);

// 비밀번호 해시
$hash = password_hash($userpw, PASSWORD_DEFAULT);

// 회원 저장
$sql = "INSERT INTO members (username, userid, userpw, email) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $username, $userid, $hash, $email);

if (mysqli_stmt_execute($stmt)) {
    $new_id = mysqli_insert_id($conn);
    // 자동 로그인 처리
    session_regenerate_id(true);
    $_SESSION['user_id'] = $new_id;
    $_SESSION['username'] = $username;
    mysqli_stmt_close($stmt);
    header('Location: welcome.php');
    exit;
} else {
    mysqli_stmt_close($stmt);
    echo "회원가입 실패: " . htmlspecialchars(mysqli_error($conn));
    exit;
}
?>
