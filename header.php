<?php
// 세션이 없으면 시작 (header.php가 가장 먼저 include되는 파일이라고 가정합니다.)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Harumoto Games - Official Website</title>
    
    <!-- CSS 파일 로드 (파일명이 style.css라고 가정) -->
    <link rel="stylesheet" href="style.css"> 
    
    <!-- ⬇️ Press Start 2P 폰트 로드 (가장 중요한 부분) ⬇️ -->
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    
</head>
<body>

<header class="header">

    <a href="index.php" class="logo-link">
        <div class="logo">
            <!-- 폰트 적용을 위해 alt 속성은 그대로 유지 -->
            <img src="images/logo.png" alt="Harumoto Games">
            
            <!-- 픽셀 폰트가 적용될 텍스트 -->
            <span class="logo-text">HARUMOTO GAMES</span>
        </div>
    </a>

    <nav class="nav">
    <a href="index.php">HOME</a>
    <a href="products.php">PRODUCTS</a>
    <a href="news_list.php">NEWS</a>
    <a href="support_list.php">SUPPORT</a>
    <a href="board_list.php">COMMUNITY</a>
    
    <?php
    // 1. 관리자로 로그인한 경우 -> [관리자 대시보드] 버튼 표시
    if (isset($_SESSION['admin_id'])) { 
    ?>
        <!-- 영어에 픽셀 폰트가 적용됩니다. -->
        <a href="admin_dashboard.php" style="color:#ff2d55; font-weight:bold;">[ADMIN MODE]</a>
        <a href="admin_logout.php">LOGOUT</a>

    <?php 
    // 2. 일반 회원으로 로그인한 경우 -> [로그아웃] 버튼 표시
    } elseif (isset($_SESSION['user_id'])) { 
    ?>
        <a href="logout.php">LOGOUT</a>
        <a href="welcome.php">MY PAGE</a>

    <?php 
    // 3. 아무도 로그인 안 한 경우 -> [로그인] 버튼 표시
    } else { 
    ?>
        <a href="login_index.php">LOGIN</a>
    <?php } ?>
</nav>
</header>
<!-- 이전 코드 끝 -->