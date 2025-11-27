<?php
session_start();
// PDO 연결을 위해 db.php를 포함합니다.
require 'db.php'; 

// 관리자 로그인 체크
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ⭐️ 이 PHP 로직은 원본 그대로 유지됩니다. ⭐️
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    // 파일 업로드 처리
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image_name = basename($_FILES['image']['name']);
        $target_dir = 'news_images/';
        $target_path = $target_dir . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            // PDO를 사용한 데이터베이스 삽입
            try {
                $sql = "INSERT INTO news (title, content, image) VALUES (?, ?, ?)";
                $stmt = $db->prepare($sql);
                $stmt->execute([$title, $content, $image_name]); 
                
                header('Location: admin_news_add.php?msg=' . urlencode('새 뉴스가 등록되었습니다: ' . htmlspecialchars($title)));
                exit;

            } catch (PDOException $e) {
                $error = "데이터베이스 오류: " . $e->getMessage();
            }
            
        } else {
            $error = "이미지 업로드 중 오류가 발생했습니다. 권한을 확인해 주세요.";
        }
    } else {
        $error = "이미지를 선택하거나 파일 업로드에 문제가 있습니다.";
    }
}

// URL에서 메시지/에러 가져오기
if (isset($_GET['msg'])) {
    $message = htmlspecialchars($_GET['msg']);
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title>뉴스 등록 - 관리자</title>
<link rel="stylesheet" href="style.css">
<style>
/* ⭐️ 관리자 폼 공통 스타일: 중앙 정렬 박스 ⭐️ */
body { background: #1a1a1a; color: #ccc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
.admin-header { 
    background: #333; 
    color: #fff; 
    padding: 15px 30px; 
    border-bottom: 3px solid #FFCC00; /* 🟢 변경: 녹색 구분선 */
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
}
.admin-header h1 { 
    margin: 0; 
    font-size: 28px; 
    color: #FFCC00; /* 🟢 변경: 녹색 제목 */
}
.admin-header a { color: #ccc; text-decoration: none; font-size: 14px; transition: color 0.2s; }
.admin-header a:hover { color: #fff; }

.form-box {
    max-width: 600px;
    margin: 40px auto;
    padding: 40px;
    background: #222;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
    border-top: 5px solid #2ecc71; /* 🟢 변경: 녹색 상단 테두리 */
}

.form-box h1 {
    color: #2ecc71; /* 🟢 변경: 녹색 제목 */
    text-align: center;
    margin-bottom: 30px;
    font-size: 28px;
}

/* 메시지/에러 스타일 */
.message-box { 
    padding: 15px; 
    margin-bottom: 20px; 
    border-radius: 5px; 
    text-align: center;
    font-weight: bold;
}
.message-success { 
    background: #2ecc71; 
    color: #1a1a1a;
}
.message-error { 
    background: #e74c3c; 
    color: #fff;
}

/* 폼 요소 스타일 */
label {
    display: block;
    margin-top: 15px;
    margin-bottom: 5px;
    color: #ddd;
    font-weight: bold;
}

input[type="text"],
input[type="number"],
input[type="file"],
textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #555;
    background: #1a1a1a;
    color: #fff;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 16px;
    transition: border-color 0.2s;
}

input[type="text"]:focus,
input[type="number"]:focus,
input[type="file"]:focus, 
textarea:focus {
    border-color: #2ecc71; /* 🟢 변경: 포커스 시 녹색 테두리 */
    outline: none;
}

textarea {
    min-height: 150px;
    resize: vertical;
}

/* 버튼 스타일 */
.btn-group {
    margin-top: 30px;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

.btn-primary {
    padding: 12px 25px;
    background: #2ecc71; /* 🟢 변경: 녹색 버튼 */
    color: #1a1a1a;
    border: none;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.2s;
}

.btn-primary:hover {
    background: #27ae60; /* 🟢 변경: 마우스 오버 시 더 진한 녹색 */
}

.btn-secondary {
    padding: 12px 25px;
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

<div class="admin-header">
    <h1>뉴스 등록</h1>
    <a href="admin_dashboard.php">대시보드로 돌아가기</a>
</div>

<div class="container">
    <div class="form-box">
        <h1>새로운 뉴스 콘텐츠 등록</h1>
        
        <?php if ($message): ?>
            <div class="message-box message-success">
                <?= $message ?>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="message-box message-error">
                오류: <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            
            <label for="title">뉴스 제목</label>
            <input type="text" id="title" name="title" required>
            
            <label for="content">뉴스 내용</label>
            <textarea id="content" name="content" required placeholder="뉴스 상세 내용을 입력하세요."></textarea>
            
            <label for="image">대표 이미지 파일</label>
            <input type="file" id="image" name="image" accept="image/*" required>
            <small style="display:block; color:#aaa; margin-bottom: 15px;">뉴스 기사에 사용될 메인 이미지를 선택하세요.</small>
            
            <div class="btn-group">
                <a href="admin_dashboard.php" class="btn-secondary">취소 / 대시보드</a>
                <button type="submit" class="btn-primary">뉴스 등록</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>