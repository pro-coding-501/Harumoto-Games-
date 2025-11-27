<?php
$password = 'admin123'; // 관리자 초기 비밀번호
$hash = password_hash($password, PASSWORD_DEFAULT);
echo $hash;
?>
