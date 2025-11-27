<?php
session_start();
require 'db.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$list_size = 10;
$start_from = ($page - 1) * $list_size;

// 1. 전체 게시글 수 계산 (페이징용)
$total_rows_result = mysqli_query($conn, "SELECT COUNT(*) FROM board");
$total_rows = mysqli_fetch_array($total_rows_result)[0];
$total_pages = ceil($total_rows / $list_size);

// 2. 현재 페이지의 게시글 목록과 작성자 이름 가져오기
$sql = "SELECT b.id, b.title, b.views, b.regdate, m.username 
        FROM board b 
        LEFT JOIN members m ON b.member_id = m.id
        ORDER BY b.id DESC 
        LIMIT ?, ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $start_from, $list_size);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title>커뮤니티 - Harumoto Games</title>
<link rel="stylesheet" href="style.css">
<style>
    .board-list table { width: 100%; border-collapse: collapse; margin-top: 20px; border: 2px solid #ffcc00; }
    .board-list th, .board-list td { padding: 12px; border: 1px solid #333; text-align: center; }
    .board-list th { background: #333; color: #ffcc00; }
    .board-list td a { color: #fff; text-decoration: none; }
    .board-list td a:hover { text-decoration: underline; color: #ff2d55; }
    .pagination { text-align: center; margin-top: 30px; }
    .pagination a { display: inline-block; padding: 8px 15px; margin: 0 5px; background: #333; color: #fff; text-decoration: none; border-radius: 4px; }
    .pagination a.active { background: #ff2d55; font-weight: bold; }
</style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container board-list">
        <h1 style="margin-top:40px; text-align:center;">👾 Harumoto 커뮤니티 게시판</h1>
        <div style="text-align:right; margin-bottom:10px;">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="board_write.php"><button class="primary">글쓰기 📝</button></a>
            <?php else: ?>
                <a href="login_index.php"><button class="secondary">로그인 후 글쓰기</button></a>
            <?php endif; ?>
        </div>

        <table>
            <tr>
                <th width="10%">번호</th>
                <th>제목</th>
                <th width="15%">작성자</th>
                <th width="10%">조회수</th>
                <th width="15%">작성일</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?=$row['id']?></td>
                <td style="text-align:left; padding-left:20px;">
                    <a href="board_view.php?id=<?=$row['id']?>">
                        <?=htmlspecialchars($row['title'])?>
                    </a>
                </td>
                <td><?=htmlspecialchars($row['username'] ?: '탈퇴회원')?></td>
                <td><?=$row['views']?></td>
                <td><?=date('Y-m-d', strtotime($row['regdate']))?></td>
            </tr>
            <?php endwhile; ?>
            <?php if(mysqli_num_rows($result) == 0): ?>
                <tr><td colspan="5" style="padding:30px;">아직 등록된 게시글이 없습니다.</td></tr>
            <?php endif; ?>
        </table>

        <div class="pagination">
            <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?=$i?>" class="<?=($i == $page) ? 'active' : ''?>"><?=$i?></a>
            <?php endfor; ?>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>