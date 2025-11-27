<?php
// admin_dashboard.php
session_start();
require 'db.php';

// 관리자 로그인 체크
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// 관리자 이름 고정
$admin_name = '관리자';
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title>관리자 대시보드</title>
<link rel="stylesheet" href="style.css">
<style>
    /* ⭐️ 관리자 대시보드 전용 스타일: 중앙 정렬 박스 ⭐️ */
    .admin-dashboard-box {
        max-width: 800px; /* 너비 확장 */
        margin: 80px auto; /* 👈 중앙 정렬 */
        padding: 50px 30px;
        background: #222; 
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        border: 2px solid #ffcc00; /* 관리자 강조 색상 */
    }
    .admin-dashboard-box h1 {
        color: #ffcc00;
        font-size: 32px;
        margin-bottom: 10px;
    }
    .admin-dashboard-box .lead {
        color: #ddd;
        font-size: 16px;
        margin-bottom: 40px;
    }
	/* 버튼 그룹 스타일 */
    .button-group {
        display: flex; /* 버튼을 가로로 배열 */
        justify-content: center; /* 중앙 정렬 */
        flex-wrap: wrap; /* 버튼이 많아지면 줄 바꿈 */
        gap: 15px; /* 버튼 간 간격 */
        margin-bottom: 20px;
        align-items: center; /* 수직 중앙에 정렬 */
    }
    .button-group button {
        /* 기본 버튼 스타일 재정의 */
        padding: 12px 25px;
        font-size: 16px;
        min-width: 150px;
        border-radius: 5px;
        /* 기본 버튼 색상 */
        background: #333;
        color: #fff;
        border: 1px solid #555;
        vertical-align: middle; 
        cursor: pointer;
        transition: all 0.2s;
    }
    .button-group button:hover {
        background: #444;
    }
	/* 거래처 관리 (주요 기능으로 강조) */
    .primary-action {
        background: #2ecc71; /* 눈에 띄는 색상 */
        border-color: #2ecc71;
    }
    .primary-action:hover {
        background: #27ae60;
    }
    /* 로그아웃 버튼 색상 (primary와 다르게) */
    .admin-logout-button {
        background: #cc4444;
        border-color: #cc4444;
    }
    .admin-logout-button:hover {
        background: #dd5555;
    }
</style>
</head>
<body>
    <div class="container">
        <div class="admin-dashboard-box">
            <h1>환영합니다, <?=htmlspecialchars($admin_name)?>님</h1>
            <p class="lead">관리자 전용 페이지입니다.</p>
            
            <hr style="border-color: #333; margin: 30px 0;">
			<div class="button-group">
                <a href="admin_members.php"><button>회원관리</button></a>
                <a href="admin_add_product.php"><button>제품 등록</button></a>
                <a href="admin_add_news.php"><button>뉴스 등록</button></a>
                <a href="admin_support_list.php"><button>고객 문의 관리</button></a>
            </div>
			<hr style="border-color: #333; margin: 30px 0;">

            <div class="button-group" style="margin-bottom: 0;">
                
                <a href="index.php">
                    <button style="min-width: 180px;">홈으로 가기 (일반 페이지)</button>
                </a>
				<a href="admin_logout.php">
                    <button class="admin-logout-button" style="min-width: 180px;">관리자 로그아웃</button>
                </a>
            </div>
            
        </div>
    </div>
</body>
</html>