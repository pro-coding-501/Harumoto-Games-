<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<title>Mini Game - Harumoto Games</title>
<link rel="stylesheet" href="style.css">
<style>
    /* 미니게임 페이지 전용 스타일 */
    .game-container {
        text-align: center;
        padding: 60px 0;
        background-color: #111;
        min-height: 80vh;
    }
    .game-area {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
        margin-top: 30px;
    }
    #snakeCanvas {
        border: 8px solid #333;
        background-color: #1c1c1c;
        image-rendering: pixelated;
        box-shadow: 0 0 20px rgba(255, 204, 0, 0.3);
    }
    .game-info {
        display: flex;
        justify-content: space-between;
        width: 400px;
        font-family: 'Press Start 2P', cursive; /* 레트로 폰트가 없다면 sans-serif */
        color: #fff;
        font-size: 14px;
    }
    #status-message { color: #ff2d55; font-weight: bold; }
    
    /* 게임 오버 모달 */
    .game-over-modal {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.8);
        display: flex; justify-content: center; align-items: center; z-index: 2000;
    }
    .modal-content {
        background: #222; padding: 30px; border: 4px solid #ff2d55;
        text-align: center; border-radius: 10px; max-width: 400px;
    }
    .modal-content h3 { color: #ff2d55; margin-bottom: 15px; font-size: 24px; }
    .modal-content p { color: #fff; margin-bottom: 20px; }
    .modal-content button {
        background: #ffcc00; color: #111; border: none; padding: 10px 20px;
        font-weight: bold; cursor: pointer; border-radius: 6px;
    }
</style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container game-container">
    <h1 style="color: #ffcc00; font-size: 32px; margin-bottom:10px;">🐍 RETRO SNAKE</h1>
    <p style="color: #888;">화살표 키(↑↓←→)로 뱀을 조종하세요.</p>

    <div class="game-area">
        <canvas id="snakeCanvas" width="400" height="400"></canvas>
        
        <div class="game-info">
            <div id="score">Score: 0</div>
            <div id="status-message">Press Space to Start</div>
        </div>
        
        <button class="primary" onclick="startGame()" style="margin-top: 20px;">PRESS SPACE TO START</button>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
    const canvas = document.getElementById('snakeCanvas');
    const ctx = canvas.getContext('2d');
    const scoreDisplay = document.getElementById('score');
    const statusMessage = document.getElementById('status-message');
    const primaryButton = document.querySelector('.game-area button');

    const tileSize = 20;
    const tileCount = canvas.width / tileSize;
    let snake = [];
    let food = {};
    let dx = 0;
    let dy = 0;
    let score = 0;
    let gameLoopInterval;
    let isGameOver = true;

    function initializeGame() {
        snake = [{ x: 10, y: 10 }];
        dx = 0; dy = 0; score = 0;
        scoreDisplay.textContent = 'Score: 0';
        isGameOver = true;
        createFood();
        drawCanvas();
        statusMessage.textContent = 'Press Space to Start';
        if(primaryButton) primaryButton.textContent = 'PRESS SPACE TO START';
    }

    function createFood() {
        food = {
            x: Math.floor(Math.random() * tileCount),
            y: Math.floor(Math.random() * tileCount)
        };
        for (const segment of snake) {
            if (segment.x === food.x && segment.y === food.y) {
                createFood(); return;
            }
        }
    }

    function drawCanvas() {
        ctx.fillStyle = '#1c1c1c'; 
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        ctx.strokeStyle = '#282828';
        for (let i = 0; i < tileCount; i++) {
            ctx.beginPath(); ctx.moveTo(i * tileSize, 0); ctx.lineTo(i * tileSize, canvas.height);
            ctx.moveTo(0, i * tileSize); ctx.lineTo(canvas.width, i * tileSize); ctx.stroke();
        }

        ctx.fillStyle = '#ff2d55'; 
        ctx.fillRect(food.x * tileSize, food.y * tileSize, tileSize, tileSize);

        ctx.fillStyle = '#ffcc00'; 
        snake.forEach(segment => {
            ctx.fillRect(segment.x * tileSize, segment.y * tileSize, tileSize, tileSize);
        });
    }

    function moveSnake() {
        if (dx === 0 && dy === 0) return;
        const head = { x: snake[0].x + dx, y: snake[0].y + dy };

        if (head.x < 0 || head.x >= tileCount || head.y < 0 || head.y >= tileCount) {
            endGame('Wall Hit!'); return;
        }
        for (let i = 1; i < snake.length; i++) {
            if (head.x === snake[i].x && head.y === snake[i].y) {
                endGame('Self-Collision!'); return;
            }
        }
        snake.unshift(head);
        if (head.x === food.x && head.y === food.y) {
            score += 10; scoreDisplay.textContent = 'Score: ' + score; createFood();
        } else {
            snake.pop();
        }
    }

    function changeDirection(newDx, newDy) {
        if (Math.abs(dx + newDx) !== 0 || Math.abs(dy + newDy) !== 0) {
            dx = newDx; dy = newDy;
        }
    }

    function handleKeyDown(event) {
        if(['ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'Space'].includes(event.code)) {
            event.preventDefault();
        }
        if (isGameOver && event.code === 'Space') {
            startGame(); return;
        }
        if (isGameOver) return;

        switch (event.key) {
            case 'ArrowUp': changeDirection(0, -1); break;
            case 'ArrowDown': changeDirection(0, 1); break;
            case 'ArrowLeft': changeDirection(-1, 0); break;
            case 'ArrowRight': changeDirection(1, 0); break;
        }
    }
    
    function gameLoop() { moveSnake(); drawCanvas(); }

    window.startGame = function() {
        if (!isGameOver) return;
        isGameOver = false; dx = 1; dy = 0;
        statusMessage.textContent = 'Playing...';
        if(primaryButton) primaryButton.textContent = 'GAME IS RUNNING';
        clearInterval(gameLoopInterval);
        gameLoopInterval = setInterval(gameLoop, 100);
    }

    function endGame(reason) {
        isGameOver = true;
        clearInterval(gameLoopInterval);
        statusMessage.textContent = `Game Over!`;
        if(primaryButton) primaryButton.textContent = 'PRESS SPACE TO RESTART';
        
        const messageBox = document.createElement('div');
        messageBox.className = 'game-over-modal';
        messageBox.innerHTML = `
            <div class="modal-content">
                <h3>GAME OVER!</h3>
                <p>${reason}</p>
                <p>Final Score: ${score}</p>
                <button onclick="document.body.removeChild(this.parentNode.parentNode); initializeGame()">Play Again</button>
            </div>
        `;
        document.body.appendChild(messageBox);
    }
    
    document.addEventListener('keydown', handleKeyDown);
    initializeGame();
</script>
</body>
</html>