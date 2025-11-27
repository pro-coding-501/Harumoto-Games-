<?php
// fix_data.php
require 'db.php'; // db.php의 연결 설정과 utf8 설정을 그대로 가져옵니다.

// 1. Products 초기화 및 입력
mysqli_query($conn, "TRUNCATE TABLE products");
$sql_product = "INSERT INTO products (name, description, price, image) VALUES 
('Harumoto Switch Mini', '휴대용 게임기, 5인치 화면, 4GB RAM. 어디서나 즐기는 레트로 감성.', 350000, 'switch_mini.png'),
('Harumoto Switch Pro', '고성능 게임기, 7인치 OLED 화면, 8GB RAM. 압도적인 퍼포먼스.', 550000, 'switch_pro.png'),
('Harumoto Controller X', '무선 컨트롤러, 진동/모션 지원. 그립감이 살아있는 전설의 패드.', 65000, 'controller_x.png')";
mysqli_query($conn, $sql_product);

// 2. News 초기화 및 입력
mysqli_query($conn, "TRUNCATE TABLE news");
$sql_news = "INSERT INTO news (title, content) VALUES 
('Harumoto Switch Pro 출시!', 'Harumoto Games에서 신형 Switch Pro를 출시했습니다. OLED 화면과 8GB RAM으로 최적의 게임 환경 제공.'),
('겨울 세일 이벤트 안내', '12월 한 달간 Harumoto Games 제품 겨울 세일 진행. 최대 20% 할인 혜택 제공.'),
('Harumoto Switch Mini 예약 판매 시작', '휴대용 Switch Mini 예약 판매가 오늘부터 시작됩니다. 선착순 한정 수량 제공!')";
mysqli_query($conn, $sql_news);

echo "<h1>✅ 데이터 초기화 및 한글 입력 완료!</h1>";
echo "<p><a href='products.php'>제품 목록 확인하기</a></p>";
echo "<p><a href='news_list.php'>뉴스 목록 확인하기</a></p>";
?>