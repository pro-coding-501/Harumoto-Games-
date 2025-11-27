<?php
session_start();
require 'db.php';

// 로그인 안 했으면 로그인 페이지로 보냄
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요한 서비스입니다.'); location.href='login_index.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// 내 문의 내역 가져오기 (최신순)
$sql = "SELECT id, subject, response, regdate FROM support WHERE member_id = ? ORDER BY regdate DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title>고객 지원 - Harumoto Games</title>
<link rel="stylesheet" href="style.css">
<style>
    table { width: 100%; border-collapse: collapse; margin-top: 20px; border: 2px solid #333; }
    th, td { padding: 12px; border: 1px solid #333; text-align: center; }
    th { background: #222; color: #ffcc00; }
    td a { color: #fff; text-decoration: none; }
    td a:hover { text-decoration: underline; color: #ff2d55; }
    .status-done { color: #00ff00; font-weight: bold; } /* 답변완료(초록) */
    .status-wait { color: #ff2d55; font-weight: bold; } /* 처리중(빨강) */
</style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h1>💁 고객 지원 센터</h1>
        <p>제품 사용 중 궁금한 점이나 A/S 문의를 남겨주세요.</p>
        
        <div style="text-align:right; margin-bottom:10px;">
            <a href="support_write.php"><button class="primary">새 문의 작성 📝</button></a>
        </div>

        <table>
            <tr>
                <th width="10%">번호</th>
                <th>제목</th>
                <th width="15%">상태</th>
                <th width="20%">날짜</th>
            </tr>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?=$row['id']?></td>
                    <td style="text-align:left; padding-left:20px;">
                        <a href="support_view.php?id=<?=$row['id']?>">
                            <?=htmlspecialchars($row['subject'])?>
                        </a>
                    </td>
                    <td>
                        <?php if($row['response']): ?>
                            <span class="status-done">답변완료</span>
                        <?php else: ?>
                            <span class="status-wait">처리중</span>
                        <?php endif; ?>
                    </td>
                    <td><?=date('Y-m-d', strtotime($row['regdate']))?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="padding:30px;">등록된 문의가 없습니다.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>