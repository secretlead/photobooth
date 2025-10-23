document.addEventListener("DOMContentLoaded", () => {
  const canvas = document.getElementById("gameCanvas");
  const ctx = canvas.getContext("2d");

  function getTheme() {
    return document.body.classList.contains("dark-mode") ? "dark" : "light";
  }

  const character = {
    x: 50,
    y: 110,
    width: 32,
    height: 32,
    vy: 0,
    gravity: 1.5,
    jump: -18,
    grounded: true,
    sprite: new Image()
  };

  const obstacle = {
    x: canvas.width + 100,
    y: 112,
    width: 32,
    height: 32,
    sprite: new Image(),
    speed: 5
  };
  obstacle.sprite.src = "image/egg.png";

  let gameOver = false;

  const raindrops = Array.from({ length: 50 }, () => ({
    x: Math.random() * canvas.width,
    y: Math.random() * canvas.height,
    length: Math.random() * 20 + 10,
    speed: Math.random() * 2 + 2
  }));

  function drawRain() {
    ctx.strokeStyle = 'rgba(173,216,230,0.6)';
    ctx.lineWidth = 1;
    for (let drop of raindrops) {
      ctx.beginPath();
      ctx.moveTo(drop.x, drop.y);
      ctx.lineTo(drop.x, drop.y + drop.length);
      ctx.stroke();

      drop.y += drop.speed;
      if (drop.y > canvas.height) {
        drop.y = -drop.length;
        drop.x = Math.random() * canvas.width;
      }
    }
  }

  function drawGround() {
    ctx.fillStyle = getTheme() === "dark" ? "#3a1a3f" : "#8d6e63";
    ctx.fillRect(0, 134, canvas.width, 16);
    ctx.fillStyle = getTheme() === "dark" ? "#4a2e5d" : "#81c784";
    ctx.fillRect(0, 128, canvas.width, 6);
  }

  function drawCharacter() {
    ctx.drawImage(character.sprite, character.x, character.y, character.width, character.height);
  }

  function drawObstacle() {
    ctx.drawImage(obstacle.sprite, obstacle.x, obstacle.y, obstacle.width, obstacle.height);
  }

  function update() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    if (getTheme() === 'dark') drawRain();

    character.vy += character.gravity;
    character.y += character.vy;

    if (character.y >= 110) {
      character.y = 110;
      character.vy = 0;
      character.grounded = true;
    }

    obstacle.x -= obstacle.speed;
    if (obstacle.x + obstacle.width < 0) {
      obstacle.x = canvas.width + Math.random() * 200;
    }

    if (!gameOver &&
      character.x < obstacle.x + obstacle.width &&
      character.x + character.width > obstacle.x &&
      character.y < obstacle.y + obstacle.height &&
      character.y + character.height > obstacle.y
    ) {
      gameOver = true;
      ctx.font = "12px 'Press Start 2P'";
      ctx.fillStyle = "red";
      ctx.fillText("Game Over! Click or press space to restart.", 10, 70);
      return;
    }

    drawGround();
    drawCharacter();
    drawObstacle();

    if (!gameOver) requestAnimationFrame(update);
  }

  function jump() {
    if (character.grounded && !gameOver) {
      character.vy = character.jump;
      character.grounded = false;
    }
  }

  function resetGame() {
    character.y = 110;
    character.vy = 0;
    character.grounded = true;
    obstacle.x = canvas.width + 100;
    gameOver = false;
    update();
  }

  document.addEventListener("keydown", (e) => {
    if (e.code === "Space") {
      if (gameOver) resetGame();
      else jump();
    }
  });

  canvas.addEventListener("click", () => {
    if (gameOver) resetGame();
    else jump();
  });

  function loadCharacterSprite() {
    character.sprite.src = getTheme() === "dark" ? "image/dino.png" : "image/ayam.png";
  }

  // Saat tema berubah → ubah sprite
  const observer = new MutationObserver(() => {
    loadCharacterSprite();
  });
  observer.observe(document.body, { attributes: true, attributeFilter: ['class'] });

  // Setelah sprite di-load → update jalan
  character.sprite.onload = () => {
    update();
  };

  // Set src terakhir (setelah .onload aktif)
  loadCharacterSprite();
});
