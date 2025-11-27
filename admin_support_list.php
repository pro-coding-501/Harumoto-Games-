<?php
session_start();
require 'db.php';

// 관리자 로그인 체크
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// 모든 문의 글 가져오기 (회원 정보 JOIN)
$sql = "SELECT s.id, s.subject, s.regdate, s.response, m.username, m.userid 
        FROM support s 
        LEFT JOIN members m ON s.member_id = m.id 
        ORDER BY s.id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title>고객 문의 관리 - 관리자</title>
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
        max-width: 1000px;
        margin: 0 auto; /* 중앙 정렬 */
        padding: 40px;
        background: #222;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        border-top: 5px solid #4a90e2; /* 문의 관리는 파란색 계열로 구분 */
    }

    .content-box h1 {
        color: #4a90e2;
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
        color: #4a90e2; /* 헤더 글자색 파란색 */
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

    /* 상태 표시 스타일 */
    .status-waiting { color: #ff2d55; font-weight: bold; } /* 답변대기: 빨강 */
    .status-done { color: #2ecc71; font-weight: bold; }    /* 답변완료: 초록 */

    /* 관리 버튼 스타일 */
    .manage-btn {
        padding: 6px 12px;
        background-color: #444;
        color: #fff;
        text-decoration: none;
        border-radius: 4px;
        font-size: 12px;
        transition: background 0.2s;
        border: 1px solid #555;
    }
    .manage-btn:hover {
        background-color: #4a90e2;
        border-color: #4a90e2;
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
    <h1>고객 지원 관리</h1>
    <a href="admin_dashboard.php">대시보드로 돌아가기</a>
</div>

<div class="container">
    <div class="content-box">
        <h1>고객 문의 현황</h1>
        
        <table>
            <thead>
                <tr>
                    <th width="8%">No</th>
                    <th width="15%">작성자</th>
                    <th width="40%">제목</th> <!-- 제목 공간을 넓게 확보 -->
                    <th width="12%">날짜</th>
                    <th width="10%">상태</th>
                    <th width="15%">관리</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?=$row['id']?></td>
                    <td>
                        <?=htmlspecialchars($row['username'])?><br>
                        <span style="font-size:11px; color:#888;">(<?=$row['userid']?>)</span>
                    </td>
                    <td style="text-align:left; padding-left:15px;">
                        <!-- 제목 클릭 시에도 이동하도록 링크 연결 -->
                        <a href="admin_support_reply.php?id=<?=$row['id']?>" style="text-decoration:none; color:#ddd;">
                            <?=htmlspecialchars($row['subject'])?>
                        </a>
                    </td>
                    <td><?=date('Y-m-d', strtotime($row['regdate']))?></td>
                    <td>
                        <?php if($row['response']): ?>
                            <span class="status-done">답변완료</span>
                        <?php else: ?>
                            <span class="status-waiting">답변대기</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="admin_support_reply.php?id=<?=$row['id']?>" class="manage-btn">답변하기</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                
                <?php if(mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="6" style="padding: 30px; color: #777;">등록된 문의가 없습니다.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="btn-group">
            <a href="admin_dashboard.php" class="btn-secondary">대시보드로</a>
        </div>
    </div>
</div>

</body>
</html>