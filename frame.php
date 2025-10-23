<?php
// frame.php
$frames = []; 

$frames_json_data = file_get_contents('frames.json'); 

// Kode yang aman untuk membaca JSON dan menghindari error
if ($frames_json_data !== FALSE) { 
    $decoded_data = json_decode($frames_json_data, true); 

    // Pastikan data yang di-decode adalah array yang valid
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_data)) {
        $frames = $decoded_data;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pilih Frame</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet" />
  <style>
    /* ... (Semua style CSS Anda di sini) ... */
     body {
      font-family: 'Press Start 2P', cursive;
      margin: 0;
      padding: 0;
      background-color: #fdfdfd;
      color: #333;
    }
    .navbar ul {
      list-style: none;
      display: flex;
      justify-content: center;
      padding: 10px;
      margin: 0;
      background: #ffe0e0;
      border-bottom: 2px solid #ccc;
    }
    .navbar ul li {
      margin: 0 15px;
    }
    .navbar ul li a {
      text-decoration: none;
      color: #333;
    }
    .frame-select {
      padding: 30px;
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }
    .frame-select h1 {
      margin-bottom: 20px;
      font-size: 16px;
    }
    #searchFrame {
      padding: 10px;
      width: 80%;
      max-width: 400px;
      margin-bottom: 20px;
      font-size: 10px;
      font-family: 'Press Start 2P', cursive;
      border: 2px solid #ccc;
      border-radius: 6px;
      text-align: center;
      background-color: #fff0f5;
      color: #333;
      outline: none;
      box-shadow: 2px 2px 0 #888;
      transition: 0.2s ease;
    }
    #searchFrame:focus {
      border-color: #ff80ab;
      box-shadow: 2px 2px 0 #ff4081;
      background-color: #ffeaf4;
    }
    .frame-gallery {
      display: flex;
      overflow-x: auto;
      gap: 20px;
      padding: 10px 0;
      justify-content: center;
      scroll-snap-type: x mandatory;
      flex-wrap: wrap;
      width: 80%;
    }

    .frame-option {
      flex: 0 0 auto;
      width: 200px;
      scroll-snap-align: center;
      text-align: center;
      align-items: center;
    }
    .frame-option img {
      width: 100%;
      height: auto;
      border: 2px solid #ccc;
      border-radius: 6px;
      margin-bottom: 5px;
      align-content: center;
      align-items: center;
    }
    .frame-option button {
      font-size: 10px;
      padding: 5px;
      background-color: #ff80ab;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .frame-option button:hover {
      background-color: #ff4081;
    }
    footer {
      text-align: center;
      padding: 15px;
      font-size: 10px;
      color: #888;
      border-top: 1px solid #eee;
    }
    .footer-links a {
      color: #888;
      margin: 0 5px;
      text-decoration: none;
    }
    body.dark-mode {
      background-color: #121212;
      color: #f0f0f0;
    }
    body.dark-mode .navbar {
      background: #2e2e2e;
      border-bottom-color: #444;
    }
    body.dark-mode .navbar a {
      color: #f0f0f0;
    }
    body.dark-mode .navbar ul {
      background-color: #1a1a1a;
    }
    body.dark-mode .navbar li a {
       color: #f0f0f0;
    }
    body.dark-mode .navbar li a:hover {
      color: #cc77ff;
    }
    body.dark-mode .frame-option img {
      border-color: #666;
    }
    body.dark-mode .frame-option button {
      background-color: #cc77ff;
    }
    body.dark-mode .frame-option button:hover {
      background-color: #aa44ff;
    }
    body.dark-mode footer {
      color: #aaa;
      border-top-color: #444;
    }
    body.dark-mode .footer-links a {
      color: #aaa;
    }
    body.dark-mode #searchFrame {
      background-color: #1c1c2c;
      color: #fff;
      border-color: #666;
      box-shadow: 2px 2px 0 #000;
    }
    body.dark-mode #searchFrame:focus {
      border-color: #cc77ff;
      box-shadow: 2px 2px 0 #aa44ff;
      background-color: #2a2a3a;
    }
  </style>
</head>
<body>
  <nav class="navbar">
    <ul>
      <li><a href="index.html">Home</a></li>
      <li><a href="support.html">Support</a></li>
      <li><a href="game.html">Game</a></li>
    </ul>
  </nav>

  <section class="frame-select">
    <h1>Pilih Frame Photobooth Kamu!</h1>

    <input type="text" id="searchFrame" placeholder="Cari gaya frame (ex: cute, retro, pastel...)" />

    <div class="frame-gallery" id="frameGallery">
      
        <?php if (!empty($frames)): ?>
            <?php foreach ($frames as $frame): ?>
                <div class="frame-option" data-style="<?= htmlspecialchars($frame['keyword']) ?>">
                    <img src="<?= htmlspecialchars($frame['path']) ?>" alt="<?= htmlspecialchars($frame['nama']) ?>" />
                    <button onclick="selectFrame('<?= htmlspecialchars($frame['path']) ?>')">Pilih</button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Belum ada frame yang tersedia.</p>
        <?php endif; ?>
    </div>
  </section>

  <footer>
    <div class="footer-links">
      <a href="#dev">About Dev</a> |
      <a href="#feedback">Feedback</a> |
      <a href="#support">Support</a>
    </div>
    <p>&copy; 2025 Coqbooth</p>
  </footer>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const theme = localStorage.getItem("theme");
      if (theme === "dark") {
        document.body.classList.add("dark-mode");
      }
    });

    function selectFrame(frameUrl) {
      localStorage.setItem("selectedFrame", frameUrl);
      window.location.href = "camera.html";
    }

    document.getElementById("searchFrame").addEventListener("input", function () {
      const keyword = this.value.toLowerCase();
      document.querySelectorAll(".frame-option").forEach(option => {
        const style = option.getAttribute("data-style").toLowerCase();
        option.style.display = style.includes(keyword) ? "block" : "none";
      });
    });
  </script>
</body>
</html>