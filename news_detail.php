<?php
session_start();
// db.php를 포함하여 mysqli 연결 객체 $conn을 가져옵니다.
require 'db.php';

// ID 유효성 검사 및 리디렉션
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: news_list.php');
    exit;
}

$id = (int)$_GET['id'];
$title = $content = $regdate = $post_date = $author = null; // 결과 변수 초기화
$found = false;

// 쿼리: title, content, regdate, post_date, author 컬럼을 모두 포함
$sql = "SELECT title, content, regdate, post_date, author FROM news WHERE id=?";
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    
    // 이어서 1b 블록의 코드가 실행되어야 합니다.
// (1a 블록에서 이어짐)
    // 모든 컬럼을 바인딩
    mysqli_stmt_bind_result($stmt, $title, $content, $regdate, $post_date, $author);
    
    if (mysqli_stmt_fetch($stmt)) {
        $found = true;
    }
    mysqli_stmt_close($stmt);
}

mysqli_close($conn); // DB 연결 종료

$author_display = '미상'; 
$date_display = '날짜 정보 없음'; 

if ($found) {
    if (empty($author) || strpos($author, '???') !== false) {
        $author_display = '관리자'; // 작성자 깨짐 해결
    } else {
        $author_display = htmlspecialchars($author);
    }
    
    if (!empty($post_date) && $post_date !== '0000-00-00 00:00:00') {
        $date_display = htmlspecialchars(date('Y-m-d', strtotime($post_date)));
    } elseif (!empty($regdate) && $regdate !== '0000-00-00 00:00:00') {
        $date_display = htmlspecialchars(date('Y-m-d', strtotime($regdate)));
    }
}
?>
<?php 
$author_display = '미상'; // 작성자 기본값
$date_display = '날짜 정보 없음'; // 날짜 기본값

if ($found) {
    // 1. 작성자 표시: 값이 없거나 '???'가 포함되어 있으면 '관리자'로 대체
    if (empty($author) || strpos($author, '???') !== false) {
        $author_display = '관리자';
    } else {
        $author_display = htmlspecialchars($author);
    }
    
    // 2. 날짜 표시: post_date > regdate 순으로 유효한 날짜 사용
    if (!empty($post_date) && $post_date !== '0000-00-00 00:00:00') {
        $date_display = htmlspecialchars(date('Y-m-d', strtotime($post_date)));
    } elseif (!empty($regdate) && $regdate !== '0000-00-00 00:00:00') {
        $date_display = htmlspecialchars(date('Y-m-d', strtotime($regdate)));
    }
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $found ? htmlspecialchars($title) : '기사를 찾을 수 없음' ?> - Harumoto Games</title>
<style>
/* 다크 테마 및 반응형 스타일 */
body { background: #1a1a1a; color: #e0e0e0; font-family: sans-serif; line-height: 1.6; margin: 0; padding: 0; }
.container { 
    max-width: 900px; 
    width: 95%;
    margin: 30px auto; 
    background: #222;
    padding: 30px min(4vw, 40px);
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.6);
}
@media (max-width: 600px) { .container { padding: 20px; } }
.news-title {
    color: #ffcc00; 
    font-size: clamp(28px, 5vw, 36px);
    margin-bottom: 15px;
    border-bottom: 2px solid #333;
    padding-bottom: 15px;
}
.news-meta {
    font-size: 14px;
    color: #aaa;
    margin-bottom: 30px;
    display: flex;
    flex-wrap: wrap; 
    gap: 15px;
}
.meta-author { font-weight: bold; color: #ffcc00; }
.content-text {
    background-color: #1f1f1f;
    padding: 25px;
    border-radius: 8px;
    border: 1px solid #333;
    min-height: 150px;
    white-space: pre-wrap; /* 줄 바꿈 유지 */
    color: #e0e0e0;
}
</style>
<style>
/* 2/4에서 이어서... */
.back-button {
    display: inline-block; margin-top: 30px; padding: 12px 25px;
    background-color: #ffcc00; color: #1a1a1a; text-decoration: none;
    font-weight: bold; border-radius: 50px; border: none; cursor: pointer;
    transition: background-color 0.2s, transform 0.1s;
    box-shadow: 0 4px #e6b800;
}
.back-button:hover {
    background-color: #e6b800; transform: translateY(1px); box-shadow: 0 3px #cc9900;
}
.error-box {
    text-align: center; padding: 50px; color: #d9534f;
    background-color: #301010; border: 1px solid #500000; border-radius: 8px;
}
</style>
</head>
<body>
<div class="container">
<?php if ($found): ?>
        <h1 class="news-title"><?= htmlspecialchars($title) ?></h1>
        
        <div class="news-meta">
            <!-- 작성자 표시 -->
            <span>작성자: <span class="meta-author"><?= $author_display ?></span></span>
            <!-- 날짜 표시 -->
            <span>게시일: <?= $date_display ?></span>
        </div>
        
        <!-- 내용 출력 (CSS pre-wrap으로 줄 바꿈 처리) -->
        <div class="content-text">
            <?= htmlspecialchars($content) ?>
        </div>
        
    <?php else: ?>
        <div class="error-box">
            <h2>기사를 찾을 수 없습니다.</h2>
            <p>선택하신 뉴스가 존재하지 않거나, 잘못된 접근 경로입니다.</p>
        </div>
    <?php endif; ?>
    
    <a href="news_list.php" class="back-button">← 목록으로 돌아가기</a>
</div>
</body>
</html>