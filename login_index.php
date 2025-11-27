<?php
session_start();
require 'db.php'; // DB 연결 코드 추가 (로그인 처리 시 필요)
// 이미 로그인 되어 있다면 메인 페이지로 보냄
if(isset($_SESSION['user_id'])){
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 주의: login_ok.php로 보내지 않고, 이 파일 안에서 로그인 처리를 해야 합니다. 
    // 현재 폼 action이 'login_ok.php'라면 해당 파일을 사용하고, 
    // 아래 코드는 이 파일 안에서 처리하는 경우를 가정합니다.
    // *********** 로그인 처리 로직은 생략 ************ // ************ (login_ok.php에 있다고 가정) ************
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="utf-8">
    <title>로그인 - Harumoto Games</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* 폼 박스를 중앙에 배치하고 스타일링하는 전용 CSS */
        .login-box {
            max-width: 400px; /* 폼 너비를 제한 */
            margin: 80px auto; /* 👈 이 코드가 login-box를 중앙에 정렬합니다. */
            padding: 40px;
            background: #222; /* 어두운 배경 */
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
            border: 1px solid #333;
            text-align: center; /* 내부 요소 가운데 정렬 (선택사항) */
        }
        .login-box h1 { color: #ffcc00; margin-bottom: 30px; font-size: 24px; }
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
        .login-box .button-group {
            margin-top: 20px;
        }
        /* 추가: 버튼을 100%로 채우기 */
        .login-box .primary {
            width: 100%;
            padding: 12px;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>
    <div class="container">
        <div class="login-box"> <h1>HARUMOTO GAMES</h1>
            <form method="post" action="login_ok.php">
                <label for="userid">아이디</label>
                <input type="text" id="userid" name="userid" required placeholder="아이디를 입력하세요">
                <label for="userpw">비밀번호</label>
                <input type="password" id="userpw" name="userpw" required placeholder="비밀번호를 입력하세요">
                <button type="submit" class="primary">
                    로그인
                </button>
            </form>
            <div class="button-group">
                <a href="register.php">회원가입</a>
                <span>|</span>
                <a href="#">ID/PW 찾기 (미구현)</a>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>