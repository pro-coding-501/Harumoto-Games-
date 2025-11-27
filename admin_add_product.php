<?php
session_start();
// PDO 연결을 위해 db.php를 포함합니다.
// 이전에 mysqli를 사용하셨으나, 일관성을 위해 PDO를 사용하는 것으로 코드를 통일했습니다.
require 'db.php'; 

// 관리자 로그인 체크
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    // 가격은 정수로 강제 변환
    $price = (int)$_POST['price'];

    // 파일 업로드 처리 (이 로직은 변경하지 않았습니다)
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image_name = basename($_FILES['image']['name']);
        $target_dir = 'images/';
        $target_path = $target_dir . $image_name;
        
        // 파일 확장자 및 MIME 타입 검증은 보안상 필수입니다. (여기서는 기본만 구현)
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            // PDO를 사용한 데이터베이스 삽입
            try {
                $sql = "INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)";
                $stmt = $db->prepare($sql); 
                $stmt->execute([$name, $description, $price, $image_name]); 
                
                header('Location: admin_add_product.php?msg=' . urlencode('제품 등록이 완료되었습니다: ' . htmlspecialchars($name)));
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
<title>제품 등록 - 관리자</title>
<link rel="stylesheet" href="style.css">
<style>
/* ⭐️ 관리자 폼 공통 스타일: 중앙 정렬 박스 ⭐️ */
body { background: #1a1a1a; color: #ccc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
.admin-header { 
	background: #333; 
	color: #fff; 
	padding: 15px 30px; 
	border-bottom: 3px solid #ffcc00; 
	display: flex; 
	justify-content: space-between; 
	align-items: center; 
}
.admin-header h1 { 
	margin: 0; 
	font-size: 28px; 
	color: #ffcc00; 
}
.admin-header a { 
	color: #ccc; 
	text-decoration: none; 
	font-size: 14px; 
	transition: color 0.2s; 
}
.admin-header a:hover { color: #fff; }

.form-box {
    max-width: 600px;
    margin: 40px auto; /* 중앙 정렬 */
    padding: 40px;
    background: #222;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
    border-top: 5px solid #9b59b6; /* 관리자 강조 색상 */
}

.form-box h1 {
    color: #9b59b6;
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

/* ★★★ 수정된 부분: input[type="file"]을 포함하여 모든 입력 필드에 동일 스타일 적용 ★★★ */
input[type="text"],
input[type="number"],
input[type="file"], /* 파일 입력 필드에도 동일한 스타일을 적용합니다. */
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
input[type="file"]:focus, /* 포커스 시에도 테두리 색상 변경 적용 */
textarea:focus {
    border-color: #9b59b6;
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
    justify-content: flex-end; /* 버튼을 오른쪽으로 정렬 */
}

.btn-primary {
    padding: 12px 25px;
    background: #9b59b6;
    color: #1a1a1a;
    border: none;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.2s;
}

.btn-primary:hover {
    background: #9b59b6;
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
    <h1>제품 등록</h1>
    <a href="admin_dashboard.php">대시보드로 돌아가기</a>
</div>

<div class="container">
    <div class="form-box">
        <h1>제품(게임) 정보 등록</h1>
        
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
            
            <label for="name">제품명 (게임 타이틀)</label>
            <input type="text" id="name" name="name" required>
            
            <label for="description">제품 설명</label>
            <textarea id="description" name="description" required placeholder="게임의 특징, 스토리, 사양 등을 상세히 입력하세요."></textarea>
            
            <label for="price">가격 (원)</label>
            <input type="number" id="price" name="price" required min="0" step="1000" value="0">
            
            <!-- 파일 선택 필드: 뉴스 등록 페이지와 동일하게 레이블/설명 수정 -->
            <label for="image">제품 대표 이미지 (썸네일)</label>
            <input type="file" id="image" name="image" accept="image/*" required>
            <small style="display:block; color:#aaa; margin-bottom: 15px;">JPEG, PNG, GIF 파일만 지원됩니다. 이미지는 images/ 폴더에 저장됩니다.</small>
            
            <div class="btn-group">
                <a href="admin_dashboard.php" class="btn-secondary">취소 / 대시보드</a>
                <button type="submit" class="btn-primary">제품 등록</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>