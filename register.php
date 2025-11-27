<?php
// register.php (이전 register.html)
session_start();
// 회원가입 페이지는 DB 연결이 필수는 아니지만, 일관성을 위해 포함
require 'db.php'; 

// 이미 로그인 되어 있다면 환영 페이지로 보냄
if (isset($_SESSION['user_id'])) {
    header('Location: welcome.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="utf-8">
    <title>회원가입 - Harumoto Games</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .register-box {
            max-width: 500px; /* 폼 너비를 제한 */
            margin: 50px auto; /* 위/아래 여백, 중앙 정렬 */
            padding: 40px;
            background: #222; 
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
            border: 1px solid #333;
        }
        .register-box h1 {
            color: #ffcc00; 
            margin-bottom: 30px;
            font-size: 24px;
            text-align: center;
        }
        .register-box label {
            display: block; 
            margin-bottom: 5px;
            color: #ccc;
        }
        .register-box input {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #555;
            background-color: #111;
            color: #fff;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .register-box .primary {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <div class="register-box">
            <h1>회원가입</h1>
            <p class="lead" style="text-align:center;">빠르게 가입하고 서비스를 이용하세요.</p>

            <form action="register_ok.php" method="post">
                <label>이름</label>
                <input type="text" name="username" required>

                <label>아이디 (로그인 시 사용)</label>
                <input type="text" name="userid" required>

                <label>비밀번호</label>
                <input type="password" name="userpw" required minlength="6">

                <label>이메일</label>
                <input type="email" name="email">

                <button type="submit" class="primary">회원가입</button>
            </form>

            <div class="footer-links" style="text-align:center;">
                <p class="small">이미 계정이 있으신가요?</p>
                <a href="login_index.php"><button class="secondary">로그인으로 돌아가기</button></a>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>