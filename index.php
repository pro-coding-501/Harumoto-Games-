<?php
// index.php — Harumoto Games 메인페이지
// require_once를 사용하여 안전하게 인클루드 경로를 변경합니다.

// PHP 오류 표시를 일시적으로 비활성화하여 혹시 모를 에러 출력을 막습니다.
ini_set('display_errors', 0);
error_reporting(0);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<title>Harumoto Games - Retro Spirit, Modern Power</title>
<link rel="stylesheet" href="style.css">

<style>
/* ------------------------------
   타이핑 효과용 CSS (인라인)
--------------------------------*/
/* 커서 */
.hero-text h1::after {
    content: "";
    display: inline-block;
    width: 4px;
    height: 1em;
    margin-left: 8px;
    background: #ffcc00; /* 커서 색상 */
    vertical-align: middle;
    opacity: 1;
    animation: blink 0.7s steps(1) infinite;
}

@keyframes blink {
    0% { opacity: 1; }
    50% { opacity: 0; }
    100% { opacity: 1; }
}

/* 텍스트가 타이핑되는 동안만 overflow 숨김 */
.hero-text h1.typing {
    overflow: hidden;
}
</style>

</head>
<body>

<?php require_once 'header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-text">
        <!-- 'typing' 클래스는 JS에서 제어 -->
        <h1 class="typing">HARUMOTO GAMES</h1>
        <p>1980년대 일본 게임기 감성을 현대 기술로 재해석하다.</p>
        <button class="hero-btn" onclick="location.href='products.php'">최신 콘솔 보기 →</button>
    </div>

    <div class="hero-img">
        <img src="images/console_main.png" alt="Harumoto Console">
    </div>
</section>

<!-- Highlight Grid -->
<section class="home-grid">

    <a href="products.php" class="grid-item-link">
        <div class="grid-item">
            <img src="images/icon_console.png" alt="게임 콘솔">
            <h3>게임 콘솔</h3>
            <p>Harumoto의 새로운 세대 하이브리드 레트로 콘솔.</p>
        </div>
    </a>

    <a href="news_list.php" class="grid-item-link">
        <div class="grid-item">
            <img src="images/icon_news.png" alt="회사 뉴스">
            <h3>회사 뉴스</h3>
            <p>게임 업계 최신 소식과 Harumoto 개발 리포트.</p>
        </div>
    </a>

    <a href="support_list.php" class="grid-item-link">
        <div class="grid-item">
            <img src="images/icon_support.png" alt="고객지원">
            <h3>고객지원</h3>
            <p>온라인 A/S, 사용 설명서, FAQ 제공.</p>
        </div>
    </a>
</section>

<?php require_once 'footer.php'; ?>

<!-- 🕹️ 우측 하단 플로팅 미니게임 버튼 🕹️ -->
<a href="minigame.php" class="floating-game-btn" title="미니게임 하러 가기">
    <span class="btn-icon">🕹️</span>
    <span class="btn-text">PLAY MINIGAME!</span>
</a>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 타이핑 효과 대상 요소 선택
        const h1 = document.querySelector('.hero-text h1');
        if (!h1) return;

        // 원본 텍스트 저장 및 초기화
        const textToType = h1.textContent;
        h1.textContent = '';
        
        // 커서 깜빡임 애니메이션을 위한 클래스 추가
        h1.classList.add('typing');

        const typingSpeed = 100; // 문자당 100ms
        let charIndex = 0;

        function typeWriter() {
            if (charIndex < textToType.length) {
                h1.textContent += textToType.charAt(charIndex);
                charIndex++;
                setTimeout(typeWriter, typingSpeed);
            } else {
                // 타이핑 완료 후 'typing' 클래스를 제거하여 애니메이션이 끝나도록 처리
                h1.classList.remove('typing');
            }
        }
        
        // 500ms 지연 후 타이핑 시작
        setTimeout(typeWriter, 500);
    });
</script>

</body>
</html>