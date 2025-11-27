<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="utf-8">
    <title>개인정보처리방침 - Harumoto Games</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .terms-content {
            background: #1d1d1d;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #333;
            line-height: 1.8;
            font-size: 14px;
            color: #ddd;
        }
        .terms-content h2 {
            color: #ffcc00;
            margin-top: 25px;
            margin-bottom: 15px;
            border-bottom: 1px dashed #555;
            padding-bottom: 5px;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container" style="min-height: 60vh;">
        <h1 style="color: #fff; margin-top: 40px; margin-bottom: 30px; text-align: center;">개인정보 처리방침</h1>
        
        <div class="terms-content">
            <p>Harumoto Games 주식회사(이하 '회사')는 정보통신망 이용촉진 및 정보보호 등에 관한 법률 및 개인정보보호법 등 관련 법령상의 개인정보보호 규정을 준수하며, 이용자의 개인정보 보호에 최선을 다하고 있습니다.</p>
            
            <h2>1. 수집하는 개인정보의 항목 및 수집 방법</h2>
            <p>회사는 회원가입, 서비스 이용 등을 위해 아래와 같은 개인정보를 수집하고 있습니다.</p>
            <ul>
                <li>**필수 항목:** 이름, 아이디, 비밀번호</li>
                <li>**선택 항목:** 이메일 주소</li>
                <li>**수집 방법:** 회원가입 시, 서비스 이용 중 생성 정보 수집</li>
            </ul>
            
            <h2>2. 개인정보의 수집 및 이용 목적</h2>
            <p>회사는 수집한 개인정보를 다음의 목적을 위해 활용합니다.</p>
            <ol>
                <li>회원 관리 및 본인 확인</li>
                <li>서비스 제공에 관한 계약 이행 및 요금 정산 (제품 배송 등)</li>
                <li>고객 지원 (불만 처리 및 고지 사항 전달)</li>
            </ol>
            
            <h2>3. 개인정보의 보유 및 이용 기간</h2>
            <p>원칙적으로, 개인정보 수집 및 이용목적이 달성된 후에는 해당 정보를 지체 없이 파기합니다. 다만, 관계법령의 규정에 의하여 보존할 필요가 있는 경우 회사는 아래와 같이 관계법령에서 정한 기간 동안 회원정보를 보관합니다.</p>
            
            <p style="margin-top: 30px; text-align: right; color: #777;">시행일자: 2025년 11월 21일</p>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>