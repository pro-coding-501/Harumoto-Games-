<?php
// db.php
$host = 'localhost';
$user = 'root';
$pw = ''; // XAMPP 기본 비밀번호는 비어있음
$dbName = 'memberdb';

$conn = mysqli_connect($host, $user, $pw, $dbName);

if(mysqli_connect_errno()){
    echo "DB 연결 실패: " . mysqli_connect_error();
    exit;
}
// 한글 깨짐 방지
mysqli_set_charset($conn, "utf8mb4");
?>