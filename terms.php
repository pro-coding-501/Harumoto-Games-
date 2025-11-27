<?php 
session_start();
// 약관 페이지는 DB 연결이 필수는 아님
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="utf-8">
    <title>이용약관 - Harumoto Games</title>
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
        <h1 style="color: #fff; margin-top: 40px; margin-bottom: 30px; text-align: center;">이용약관</h1>
        
        <div class="terms-content">
            <p>본 약관은 Harumoto Games 주식회사(이하 '회사')가 운영하는 Harumoto Games 웹사이트 및 관련 서비스(이하 '서비스')의 이용과 관련하여 회사와 회원 간의 권리, 의무 및 책임사항 등을 규정함을 목적으로 합니다.</p>
            
            <h2>제1조 (목적)</h2>
            <p>본 약관은 회원이 서비스를 이용함에 있어 회사와 회원의 권리•의무 및 책임사항을 규정함을 목적으로 합니다.</p>
            
            <h2>제2조 (회원의 의무)</h2>
            <ol>
                <li>회원은 관계법령, 본 약관의 규정, 이용안내 및 회사가 서비스와 관련하여 고지한 사항 등을 준수하여야 하며, 기타 회사의 업무에 방해되는 행위를 하여서는 안 됩니다.</li>
                <li>회원은 서비스 이용을 위해 등록할 경우 현재의 사실과 일치하는 완전한 정보를 제공하고 변경사항이 발생할 경우 즉시 갱신하여야 합니다.</li>
                <li>회원은 아이디(ID)와 비밀번호를 관리할 책임이 있으며, 이를 제3자가 이용하도록 하여서는 안 됩니다.</li>
            </ol>
            
            <h2>제3조 (서비스 이용의 제한 및 정지)</h2>
            <p>회사는 다음 각 호의 사유에 해당하는 경우 회원의 서비스 이용을 제한하거나 정지시킬 수 있습니다.</p>
            <ol>
                <li>다른 회원의 서비스 이용을 방해하거나 그 정보를 도용하는 등 전자거래질서를 위협하는 경우</li>
                <li>서비스 운영을 고의로 방해하는 경우</li>
                <li>본 약관을 위반한 경우</li>
            </ol>
            
            <p style="margin-top: 30px; text-align: right; color: #777;">시행일자: 2025년 11월 21일</p>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>