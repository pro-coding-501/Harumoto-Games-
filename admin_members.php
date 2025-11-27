<?php
session_start();
require 'db.php';

// 관리자 로그인 체크
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// 회원 목록 조회
$sql = "SELECT id, username, userid, email, regdate FROM members ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title>회원 목록 - 관리자</title>
<link rel="stylesheet" href="style.css">
<style>
    /* ⭐️ 관리자 공통 스타일 적용 ⭐️ */
    body { background: #1a1a1a; color: #ccc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; }
    
    /* 헤더 스타일 */
    .admin-header { 
        background: #333; 
        color: #fff; 
        padding: 15px 30px; 
        border-bottom: 3px solid #ffcc00; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
    }
    .admin-header h1 { margin: 0; font-size: 28px; color: #ffcc00; }
    .admin-header a { color: #ccc; text-decoration: none; font-size: 14px; transition: color 0.2s; }
    .admin-header a:hover { color: #fff; }

    /* 컨테이너 및 박스 스타일 */
    .container {
        padding: 40px 20px;
    }

    .content-box {
        max-width: 1000px; /* 테이블이 넓으므로 폭을 넓게 설정 */
        margin: 0 auto; /* 중앙 정렬 */
        padding: 40px;
        background: #222;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        border-top: 5px solid #ff2d55; /* 회원 관리는 빨간색 포인트 */
    }

    .content-box h1 {
        color: #ff2d55;
        text-align: center;
        margin-bottom: 30px;
        font-size: 28px;
    }

    /* 테이블 스타일 */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
        background-color: #1a1a1a;
    }

    th, td {
        padding: 15px;
        text-align: center;
        border-bottom: 1px solid #444;
    }

    th {
        background-color: #333;
        color: #ffcc00;
        font-weight: bold;
        text-transform: uppercase;
        font-size: 14px;
    }

    td {
        font-size: 14px;
        color: #ddd;
    }

    tr:hover {
        background-color: #2a2a2a; /* 마우스 오버 효과 */
    }

    /* 상세보기 버튼 스타일 */
    .view-btn {
        padding: 6px 12px;
        background-color: #444;
        color: #fff;
        text-decoration: none;
        border-radius: 4px;
        font-size: 12px;
        transition: background 0.2s;
    }
    .view-btn:hover {
        background-color: #ff2d55;
    }

    /* 하단 버튼 그룹 */
    .btn-group {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .btn-secondary {
        padding: 10px 20px;
        background: #555;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: background 0.2s;
    }

    .btn-secondary:hover {
        background: #666;
    }
</style>
</head>
<body>

<!-- 상단 헤더 -->
<div class="admin-header">
    <h1>회원 관리</h1>
    <a href="admin_dashboard.php">대시보드로 돌아가기</a>
</div>

<div class="container">
    <div class="content-box">
        <h1>등록된 회원 목록</h1>
        
        <table>
            <thead>
                <tr>
                    <th width="10%">ID</th>
                    <th width="15%">이름</th>
                    <th width="20%">아이디</th>
                    <th width="25%">이메일</th>
                    <th width="15%">가입일</th>
                    <th width="15%">관리</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?=$row['id']?></td>
                    <td><?=htmlspecialchars($row['username'])?></td>
                    <td><?=htmlspecialchars($row['userid'])?></td>
                    <td><?=htmlspecialchars($row['email'])?></td>
                    <!-- 날짜 형식 깔끔하게 자르기 (YYYY-MM-DD) -->
                    <td><?=date('Y-m-d', strtotime($row['regdate']))?></td>
                    <td>
                        <a href="admin_member_detail.php?id=<?=$row['id']?>" class="view-btn">상세보기</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                
                <?php if(mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="6" style="padding: 30px; color: #777;">등록된 회원이 없습니다.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="btn-group">
            <a href="admin_dashboard.php" class="btn-secondary">대시보드로</a>
            <a href="admin_logout.php" class="btn-secondary" style="background-color: #8b0000;">로그아웃</a>
        </div>
    </div>
</div>

</body>
</html>