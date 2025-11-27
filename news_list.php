<?php
// DB 연결 설정
$host = 'localhost';
$user = 'root';
$pass = '';           
$db_name = 'memberdb'; // DB 이름 설정
$table_name = 'news';  // 테이블 이름 설정

// 데이터베이스 연결
$conn = mysqli_connect($host, $user, $pass, $db_name);

// 연결 실패 시 오류 메시지 출력
if (!$conn) {
    // 연결 실패 시 페이지 종료
    die('
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>DB 오류</title>
    <!-- 폰트 로드 -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap">
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <div class="container" style="color: #ff2d55; text-align: center; margin-top: 50px;">
        DB 연결 실패: ' . mysqli_connect_error() . '
    </div>
</body>
</html>');
}

// 문자 인코딩 설정 (한글 지원)
mysqli_set_charset($conn, "utf8mb4");

// =========================================================
// HTML 페이지 시작 & CSS/폰트 연결 (header.php에 없으므로 여기서 처리)
// =========================================================
// PHP 블록을 닫고 HTML을 출력합니다.
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>뉴스 목록 - HARUMOTO GAMES</title>
    
    <!-- CSS 파일 연결 -->
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
<?php
// =========================================================
// header.php 파일을 불러와 상단 메뉴 (헤더) 출력
// =========================================================
include 'header.php'; 
?>
    
    <div class="container">
    <h1 class="news-header">뉴스 아카이브 [NEWS ARCHIVE]</h1>

    <?php 
    // SQL 쿼리: 'image' 필드 조회
    $sql = "SELECT id, title, author, post_date, image FROM $table_name ORDER BY post_date DESC";
    $result = mysqli_query($conn, $sql);

    // 기본 이미지 경로 설정
    $default_image = 'images/news_default.jpg'; 

    if ($result === false) {
        echo "<div class='no-posts' style='color: #ff2d55;'>데이터 조회 오류: " . mysqli_error($conn) . "</div>";
    } else if (mysqli_num_rows($result) == 0) {
        echo "<div class='no-posts'>ERROR: NO POSTS FOUND.</div>";
    } else {
        // 결과가 있을 때 목록 출력
        while($row = mysqli_fetch_assoc($result)) { 
            
            // 작성자 이름 처리
            $author = $row['author'];
            $author_display = (empty($author) || strpos($author, '???') !== false) ? '관리자' : htmlspecialchars($author);
            
            // 날짜 포맷팅
            $date_display = !empty($row['post_date']) ? date('Y-m-d', strtotime($row['post_date'])) : '날짜 미정';
            
            // 이미지 URL 처리: DB에 값이 없으면 설정한 기본 이미지 경로($default_image) 사용
            $image_path = !empty($row['image']) ? htmlspecialchars($row['image']) : $default_image; 
        ?>
        <div class="news-item">
            
            <a href="news_detail.php?id=<?= htmlspecialchars($row['id']) ?>" class="news-thumbnail">
                <!-- 이미지 태그 -->
                <img src="<?= $image_path ?>" alt="<?= htmlspecialchars($row['title']) ?> 썸네일">
            </a>

            <div class="news-content-wrapper">
                <a href="news_detail.php?id=<?= htmlspecialchars($row['id']) ?>" class="news-title-link">
                    <?= htmlspecialchars($row['title']) ?>
                </a>
                <div class="news-meta">
                    <span class="meta-author"><?= $author_display ?></span>
                    <span class="meta-date"><?= $date_display ?></span>
                </div>
            </div>
        </div>
        <?php 
        } // while 루프 종료
    } // if/else 구문 종료
    ?>

    <?php 
    // DB 연결 해제 (메모리 정리)
    if (isset($result) && $result) { 
        mysqli_free_result($result); 
    }
    if (isset($conn)) { 
        mysqli_close($conn); 
    }
    ?>
    </div> <!-- .container 닫기 -->
    
<?php
// =========================================================
// footer.php 파일을 불러와 페이지 종료
// =========================================================
include 'footer.php'; 
?>
</body>
</html>