<?php
session_start();
require 'db.php';

$adminid = trim($_POST['adminid']);
$adminpw = $_POST['adminpw'];

$sql = "SELECT id, name, adminpw FROM admins WHERE adminid = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $adminid);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $id_db, $name_db, $hash_db);

if (mysqli_stmt_fetch($stmt)) {
    if (password_verify($adminpw, $hash_db)) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $id_db;
        $_SESSION['admin_name'] = $name_db;
        header('Location: admin_dashboard.php');
        exit;
    } else {
        echo "<script>alert('비밀번호가 일치하지 않습니다.'); history.back();</script>";
    }
} else {
    echo "<script>alert('존재하지 않는 관리자 아이디입니다.'); history.back();</script>";
}
mysqli_stmt_close($stmt);
?>
