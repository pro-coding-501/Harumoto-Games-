<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login_index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// 닉네임(username) 가져오기
$sql = "SELECT username FROM members WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user_info = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

$username = $user_info ? $user_info['username'] : '회원';
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="utf-8">
    <title>환영합니다 - Harumoto Games</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* 중앙 정렬 및 디자인 스타일 */
        .welcome-box {
            max-width: 600px;
            margin: 80px auto;
            padding: 50px 30px;
            background: #222; 
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
            border-top: 5px solid #ffcc00;
        }
        .welcome-box h1 {
            color: #ffcc00;
            font-size: 32px;
            margin-bottom: 20px;
        }
        .welcome-box p {
            color: #ddd;
            font-size: 16px;
            margin-bottom: 30px;
        }
        .link-buttons a {
            text-decoration: none;
            margin: 0 10px;
            display: inline-block;
        }
        
        /* ⭐️ [수정] 로그아웃 버튼 크기 및 스타일 정의 ⭐️ */
        .tertiary {
            /* primary/secondary와 동일한 기본 버튼 스타일을 적용합니다. */
            padding: 10px 20px; /* 크기 확보 */
            font-size: 16px; 
            color: #fff;
            background: #444; 
            border: 2px solid #444;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .tertiary:hover {
            background: #555;
            border-color: #555;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <div class="welcome-box">
            <h1>🎉환영합니다🎉</h1>
            <h1 style="font-size: 36px; margin-top: 10px;"><?=htmlspecialchars($username)?>님</h1>
            
            <p>
                로그인에 성공하셨습니다.<br>
                현재 시간: <?=date('Y-m-d H:i:s')?>
            </p>

            <hr style="border-color: #333; margin: 30px 0;">

            <div class="link-buttons">
                <a href="index.php"><button class="primary">홈으로</button></a>
                
                <a href="mypage.php"><button class="secondary">내정보관리</button></a> 
                
                <a href="logout.php"><button class="tertiary">로그아웃</button></a>
            </div>

        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>