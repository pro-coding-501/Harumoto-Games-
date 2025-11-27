<?php
session_start();
// 혹시 모를 db 연결 파일 추가 (실제 인증에는 사용되지 않음)
// require 'db.php'; 

// 이미 로그인 되어 있다면 대시보드로 리다이렉트
if (isset($_SESSION['admin_id'])) {
    header('Location: admin_dashboard.php');
    exit;
}

// 폼 제출 처리 (로그인 로직)
$error_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_id = $_POST['admin_id'] ?? '';
    $password = $_POST['password'] ?? '';

    // 관리자 ID와 비밀번호
    $valid_admin_id = 'admin';
    $valid_password = 'admin123';
    
    // 예시 인증
    if ($admin_id === $valid_admin_id && $password === $valid_password) {
        $_SESSION['admin_id'] = $admin_id;
        header('Location: admin_dashboard.php');
        exit;
    } else {
        $error_message = '관리자 ID 또는 비밀번호가 올바르지 않습니다.';
    }
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<title>관리자 로그인 - Harumoto Games</title>
<link rel="stylesheet" href="style.css">
<style>
    /* 로그인 박스 스타일 */
    .login-box {
        max-width: 400px;
        margin: 80px auto; /* 중앙 정렬 */
        padding: 40px;
        background: #222;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
        border: 1px solid #333;
        text-align: center;
        border-top: 5px solid #ff2d55; 
    }
    .login-box h1 { color: #ff2d55; margin-bottom: 30px; font-size: 24px; }
	.login-box label {
        display: block;
        text-align: left;
        margin-bottom: 5px;
        color: #ccc;
    }
    .login-box input[type="text"],
    .login-box input[type="password"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #555;
        background-color: #111;
        color: #fff;
        border-radius: 4px;
        box-sizing: border-box;
    }
	.login-box .primary {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        background: #ff2d55;
        border: 1px solid #ff2d55;
    }
</style>
</head>
<body>

<?php require_once 'header.php'; ?>

<!-- 로그인 박스 구성-->
<div class="container main-content-container">
    
    <div class="login-box"> 
        <h1>관리자 로그인</h1>

        <?php if ($error_message): ?>
            <div style="color: #ff2d55; background: #3c0c16; padding: 10px; border-radius: 4px; margin-bottom: 15px; text-align: center;">
                <?= htmlspecialchars($error_message) ?>
            </div>
        <?php endif; ?>
		<form action="admin_login.php" method="POST">
            <label for="admin_id">관리자 ID</label>
            <input type="text" id="admin_id" name="admin_id" required placeholder="관리자 ID를 입력하세요">
            
            <label for="password">비밀번호</label>
            <input type="password" id="password" name="password" required placeholder="비밀번호를 입력하세요">
            
            <button type="submit" class="primary">
                관리자 로그인
            </button>
        </form>
		<div style="margin-top: 20px; font-size: 13px;">
            <a href="index.php" style="color: #ccc; text-decoration: none;">← 메인 페이지로 돌아가기</a>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>

</body>
</html>
