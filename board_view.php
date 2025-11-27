<?php
session_start();
require 'db.php';

if (!isset($_GET['id'])) {
    header('Location: board_list.php');
    exit;
}

$board_id = (int)$_GET['id'];
$is_owner = false; // 게시글 소유자인지 여부

// 1. 조회수 증가 (이 부분은 그대로 유지)
mysqli_query($conn, "UPDATE board SET views = views + 1 WHERE id = $board_id");

// 2. 게시글 정보 가져오기 (이 부분은 그대로 유지)
$sql = "SELECT b.id, b.title, b.content, b.views, b.regdate, b.member_id, m.username 
        FROM board b 
        LEFT JOIN members m ON b.member_id = m.id
        WHERE b.id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $board_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($result);

if (!$post) {
    echo "<script>alert('게시글이 존재하지 않습니다.'); location.href='board_list.php';</script>";
    exit;
}

// 3. 소유자 확인 (이 부분은 그대로 유지)
if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['member_id']) {
    $is_owner = true;
}

// ==========================================================
// 4. [수정됨] 댓글 목록 가져오기
// ==========================================================
// 4. [수정됨] 댓글 목록 가져오기
// ==========================================================
$comments = [];
$sql_comments = "SELECT c.id, c.content, c.regdate, c.member_id, m.username 
                 FROM board_comment c 
                 LEFT JOIN members m ON c.member_id = m.id
                 WHERE c.board_id = ?
                 ORDER BY c.id ASC";
$stmt_comments = mysqli_prepare($conn, $sql_comments);
mysqli_stmt_bind_param($stmt_comments, "i", $board_id);
mysqli_stmt_execute($stmt_comments);
$result_comments = mysqli_stmt_get_result($stmt_comments);
while($row = mysqli_fetch_assoc($result_comments)) {
    $comments[] = $row;
}
mysqli_stmt_close($stmt_comments);
// ==========================================================
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title><?=htmlspecialchars($post['title'])?> - Harumoto Games</title>
<link rel="stylesheet" href="style.css">
<style>
    /* 기존 스타일 유지 */
    .post-header { border-bottom: 2px solid #ffcc00; padding-bottom: 10px; margin-bottom: 20px; }
    .post-header h1 { margin-top: 30px; font-size: 24px; color: #fff; }
    .post-info { font-size: 13px; color: #aaa; margin-bottom: 15px; }
    .post-content { background: #1d1d1d; padding: 25px; border-radius: 8px; line-height: 1.8; white-space: pre-wrap; word-wrap: break-word; }
    .action-buttons { margin-top: 20px; }

    /* [새로 추가] 댓글 영역 스타일 */
    .comment-section { margin-top: 50px; padding-top: 20px; border-top: 1px solid #333; }
    .comment-item { background: #1d1d1d; padding: 15px; border-radius: 5px; margin-bottom: 10px; }
    .comment-meta { font-size: 11px; color: #ffcc00; margin-bottom: 5px; }
    .comment-meta span { margin-right: 15px; }
    .comment-text { font-size: 14px; }
    .comment-form textarea {
        width: 100%; height: 80px; padding: 10px; 
        margin-bottom: 10px; background: #111; color: #fff; 
        border: 1px solid #444; box-sizing: border-box; resize: none;
    }
    .comment-form .primary { width: 150px; float: right; }
</style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <div class="post-header">
            <h1><?=htmlspecialchars($post['title'])?></h1>
            <div class="post-info">
                <span>작성자: <?=htmlspecialchars($post['username'] ?: '탈퇴회원')?></span> |
                <span>작성일: <?=date('Y-m-d H:i', strtotime($post['regdate']))?></span> |
                <span>조회수: <?=$post['views']?></span>
            </div>
        </div>

        <div class="post-content">
            <?=htmlspecialchars($post['content'])?>
        </div>

        <div class="action-buttons" style="text-align:right;">
            <?php if($is_owner): ?>
                <a href="board_edit.php?id=<?=$post['id']?>"><button class="secondary">수정</button></a>
                <a href="board_delete.php?id=<?=$post['id']?>" onclick="return confirm('정말로 삭제하시겠습니까?');"><button class="primary">삭제</button></a>
            <?php endif; ?>
            <a href="board_list.php"><button class="secondary" style="margin-left:15px;">목록</button></a>
        </div>
        
        <div class="comment-section">
            <h2 style="font-size: 18px; color: #fff; margin-bottom: 20px;">댓글 (<?=count($comments)?>)</h2>

<div class="comment-section">
            <h2 style="font-size: 18px; color: #fff; margin-bottom: 20px;">댓글 (<?=count($comments)?>)</h2>

            <div class="comment-list">
                <?php if (count($comments) > 0): ?>
                    <?php foreach ($comments as $comment): ?>
                        <div class="comment-item">
                            <div class="comment-meta">
                                <span>작성자: <?=htmlspecialchars($comment['username'] ?: '탈퇴회원')?></span>
                                <span>작성일: <?=date('Y-m-d H:i', strtotime($comment['regdate']))?></span>
                                
                                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $comment['member_id']): ?>
                                    <span style="float: right;">
									<a href="board_comment_edit.php?comment_id=<?=$comment['id']?>" 
                               style="color: #ffcc00; margin-right: 10px;">[수정]</a>
                                        <a href="board_comment_delete.php?comment_id=<?=$comment['id']?>" 
                                           onclick="return confirm('댓글을 삭제하시겠습니까?');" 
                                           style="color: #ff2d55;">[삭제]</a>
                                    </span>
                                <?php endif; ?>
                                </div>
                            <div class="comment-text">
                                <?=nl2br(htmlspecialchars($comment['content']))?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center; color: #777; padding: 15px; background: #1d1d1d;">등록된 댓글이 없습니다. 첫 댓글을 남겨보세요!</p>
                <?php endif; ?>
            </div>

            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="comment-form" style="margin-top: 30px;">
                    <form action="board_comment_ok.php" method="post">
                        <input type="hidden" name="board_id" value="<?=$board_id?>">
                        <textarea name="content" placeholder="댓글을 입력하세요..." required></textarea>
                        <button type="submit" class="primary">댓글 등록</button>
                    </form>
                    <div style="clear: both;"></div>
                </div>
            <?php else: ?>
                <p style="text-align: center; color: #ff2d55; margin-top: 30px;">
                    <a href="login_index.php" style="color: #ffcc00; text-decoration: underline;">로그인</a> 후 댓글을 작성할 수 있습니다.
                </p>
            <?php endif; ?>
        </div>

    <?php include 'footer.php'; ?>
</body>
</html>