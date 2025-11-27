<?php
session_start();
require 'db.php'; // 데이터베이스 연결 파일

// 로그인 상태 확인 및 리디렉션
if (!isset($_SESSION['user_id'])) {
    header('Location: login_index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// 1. GET status 메시지 처리 (업데이트 성공 후 메시지 표시용)
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'profile_success') {
        $message = '회원 정보(닉네임/이메일)가 성공적으로 업데이트되었습니다.';
    } elseif ($_GET['status'] === 'password_success') {
        $message = '비밀번호가 성공적으로 변경되었습니다.';
    }
}

// 2. 사용자 현재 정보 가져오기
// --------------------------------------------------------------------------------
// [DB 컬럼 이름 수정] 
// 비밀번호 컬럼 이름 'userpw'를 반영하여 쿼리를 수정했습니다.
// --------------------------------------------------------------------------------
$sql = "SELECT id, email, username, userpw FROM members WHERE id = ?"; 
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    // 사용자 정보가 DB에 없다면 세션 파괴 후 리디렉션
    session_destroy();
    header('Location: login_index.php');
    exit;
}

// ------------------------------------------------------------------
// 3. 폼 제출 처리 (POST 요청)
// ------------------------------------------------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // -------------------
    // 3-A. 프로필 업데이트
    // -------------------
    if ($action === 'update_profile') {
        $new_username = trim($_POST['new_username']);
        $new_email = trim($_POST['new_email']);

        if (empty($new_username) || empty($new_email)) {
            $error = '닉네임과 이메일을 모두 입력해주세요.';
        } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
            $error = '유효하지 않은 이메일 형식입니다.';
        } else {
            // 다른 사용자가 이미 사용 중인 닉네임/이메일인지 확인
            $check_sql = "SELECT id FROM members WHERE (username = ? OR email = ?) AND id != ?";
            $check_stmt = mysqli_prepare($conn, $check_sql);
            mysqli_stmt_bind_param($check_stmt, "ssi", $new_username, $new_email, $user_id);
            mysqli_stmt_execute($check_stmt);
            $check_result = mysqli_stmt_get_result($check_stmt);

            if (mysqli_num_rows($check_result) > 0) {
                $error = '이미 사용 중인 닉네임 또는 이메일입니다.';
            } else {
                // 업데이트 실행
                $update_sql = "UPDATE members SET username = ?, email = ? WHERE id = ?";
                $update_stmt = mysqli_prepare($conn, $update_sql);
                mysqli_stmt_bind_param($update_stmt, "ssi", $new_username, $new_email, $user_id);

                if (mysqli_stmt_execute($update_stmt)) {
                    // 성공 시 GET 파라미터와 함께 리디렉션
                    header('Location: mypage.php?status=profile_success');
                    exit;
                } else {
                    $error = '회원 정보 업데이트 중 오류가 발생했습니다.';
                }
                mysqli_stmt_close($update_stmt);
            }
            mysqli_stmt_close($check_stmt);
        }
    } 
    // -------------------
    // 3-B. 비밀번호 변경
    // -------------------
    elseif ($action === 'change_password') {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // --------------------------------------------------------------------------------
        // [DB 컬럼 이름 수정] $user['pw'] -> $user['userpw']
        // --------------------------------------------------------------------------------

        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = '모든 비밀번호 필드를 채워주세요.';
        } elseif ($new_password !== $confirm_password) {
            $error = '새 비밀번호와 비밀번호 확인이 일치하지 않습니다.';
        } elseif (strlen($new_password) < 6) { 
            $error = '새 비밀번호는 최소 6자 이상이어야 합니다.';
        } elseif (!password_verify($current_password, $user['userpw'])) {
            $error = '현재 비밀번호가 올바르지 않습니다.';
        } else {
            // 새 비밀번호 해시 및 업데이트
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            // --------------------------------------------------------------------------------
            // [DB 컬럼 이름 수정] 'pw' -> 'userpw'
            // --------------------------------------------------------------------------------
            $update_sql = "UPDATE members SET userpw = ? WHERE id = ?"; 
            $update_stmt = mysqli_prepare($conn, $update_sql);
            mysqli_stmt_bind_param($update_stmt, "si", $hashed_password, $user_id);

            if (mysqli_stmt_execute($update_stmt)) {
                // 성공 시 GET 파라미터와 함께 리디렉션
                header('Location: mypage.php?status=password_success');
                exit;
            } else {
                $error = '비밀번호 변경 중 오류가 발생했습니다.';
            }
            mysqli_stmt_close($update_stmt);
        }
    }
    // -------------------
    // 3-C. 회원 탈퇴
    // -------------------
    elseif ($action === 'delete_account') {
        $delete_password = $_POST['delete_password'];
        
        // --------------------------------------------------------------------------------
        // [DB 컬럼 이름 수정] $user['pw'] -> $user['userpw']
        // --------------------------------------------------------------------------------
        if (empty($delete_password)) {
            $error = '회원 탈퇴를 위해 비밀번호를 입력해주세요.';
        } elseif (!password_verify($delete_password, $user['userpw'])) { 
            $error = '비밀번호가 올바르지 않습니다. 탈퇴를 취소합니다.';
        } else {
            // 회원 탈퇴 실행
            $delete_sql = "DELETE FROM members WHERE id = ?";
            $delete_stmt = mysqli_prepare($conn, $delete_sql);
            mysqli_stmt_bind_param($delete_stmt, "i", $user_id);

            if (mysqli_stmt_execute($delete_stmt)) {
                mysqli_stmt_close($delete_stmt);
                mysqli_close($conn);

                // 세션 파괴 및 메인 페이지로 리디렉션
                session_destroy();
                header('Location: index.php?status=deleted'); 
                exit;
            } else {
                $error = '회원 탈퇴 중 오류가 발생했습니다.';
            }
            mysqli_stmt_close($delete_stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>회원정보 관리 - Harumoto Games</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* mypage.php 전용 스타일 */
        .mypage-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 40px;
            background: #222;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }

        .mypage-title {
            color: #ffcc00;
            font-size: 28px;
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 10px;
            border-bottom: 2px solid #333;
        }

        .section {
            background: #1a1a1a;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 5px solid #ff2d55;
        }

        .section h2 {
            color: #fff;
            font-size: 20px;
            margin-bottom: 20px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #333;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #ccc;
            font-weight: bold;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #444;
            background: #333;
            color: #fff;
            border-radius: 4px;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            border-color: #ffcc00;
            outline: none;
        }

        /* 메시지 스타일 */
        .error-message {
            color: #ff2d55;
            text-align: center;
            padding: 10px;
            background: rgba(255, 45, 85, 0.1);
            border: 1px solid #ff2d55;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .success-message {
            color: #ccff00; /* 밝은 녹색 계열 */
            text-align: center;
            padding: 10px;
            background: rgba(204, 255, 0, 0.1);
            border: 1px solid #ccff00;
            border-radius: 4px;
            margin-bottom: 20px;
        }


        /* 버튼 스타일은 style.css의 .primary, .secondary 사용 */
        .form-actions button {
            width: 100%;
            margin-top: 10px;
            font-size: 16px;
        }

        /* 탈퇴 버튼은 경고색으로 지정 */
        .delete-button {
            background: #cc0000;
            border-color: #cc0000;
        }
        .delete-button:hover {
            background: #990000;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <div class="mypage-container">
            <h1 class="mypage-title">회원정보 관리</h1>
            
            <?php if ($message): // 성공 메시지 출력 ?>
                <div class="success-message"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <?php if ($error): // 오류 메시지 출력 ?>
                <div class="error-message"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <!-- 1. 프로필 업데이트 섹션 -->
            <div class="section profile-update-section">
                <h2>프로필 정보 수정</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="form-group">
                        <label for="new_username">닉네임</label>
                        <input type="text" id="new_username" name="new_username" value="<?= htmlspecialchars($user['username']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="new_email">이메일</label>
                        <input type="email" id="new_email" name="new_email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="primary">정보 수정</button>
                    </div>
                </form>
            </div>

            <!-- 2. 비밀번호 변경 섹션 -->
            <div class="section password-change-section">
                <h2>비밀번호 변경</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="change_password">
                    
                    <div class="form-group">
                        <label for="current_password">현재 비밀번호</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password">새 비밀번호 (6자 이상)</label>
                        <input type="password" id="new_password" name="new_password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">새 비밀번호 확인</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="secondary">비밀번호 변경</button>
                    </div>
                </form>
            </div>
            
            <!-- 3. 회원 탈퇴 섹션 -->
            <div class="section account-delete-section">
                <h2>회원 탈퇴</h2>
                <p style="color: #ff9999; font-size: 14px; margin-bottom: 15px;">
                    경고: 회원 탈퇴 시 모든 데이터가 영구적으로 삭제되며 복구할 수 없습니다.
                </p>
                <form method="POST">
                    <input type="hidden" name="action" value="delete_account">
                    
                    <div class="form-group">
                        <label for="delete_password">비밀번호 확인</label>
                        <input type="password" id="delete_password" name="delete_password" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="primary delete-button">회원 탈퇴</button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>