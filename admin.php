<?php
$upload_dir = 'frames/'; 
$json_file = 'frames.json';
$message = '';
$redirect_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $frame_name = htmlspecialchars($_POST['frame_name']);
    $frame_keyword = htmlspecialchars($_POST['frame_keyword']);
    $file_upload = $_FILES['frame_image'];

    if ($file_upload['error'] === UPLOAD_ERR_OK) {
        $file_extension = pathinfo($file_upload['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid('frame_', true) . '.' . strtolower($file_extension);
        $destination = $upload_dir . $new_filename;

        if (move_uploaded_file($file_upload['tmp_name'], $destination)) {
            
            $new_frame_data = [
                'nama' => $frame_name,
                'path' => $destination, 
                'keyword' => strtolower($frame_name . ' ' . $frame_keyword)
            ];

            // Baca dan update JSON
            if (file_exists($json_file)) {
                $current_data = file_get_contents($json_file);
                $current_data = ($current_data !== FALSE) ? json_decode($current_data, true) : [];
                $current_data = is_array($current_data) ? $current_data : [];
                $current_data[] = $new_frame_data;
            } else {
                $current_data = [$new_frame_data];
            }

            file_put_contents($json_file, json_encode($current_data, JSON_PRETTY_PRINT));
            
            header('Location: frame.php'); 
            exit; 
            
        } else {
            $message = "❌ Gagal memindahkan file. Cek izin folder 'frames/'.";
        }
    } else {
        $message = "❌ Upload file gagal. Error code: " . $file_upload['error'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ADMIN COQBOOTH</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet" />
    <style>
        body { 
            font-family: 'Press Start 2P', cursive; 
            padding: 20px; 
            max-width: 600px; 
            margin: 0 auto; 
            background-color: #1a1a2e; /* Warna Galaxy Dark */
            color: #cc77ff; /* Warna ungu pixel */
            line-height: 1.5;
            font-size: 10px;
        }
        h1 { 
            color: #ff80ab; /* Warna Pink */
            text-align: center;
            font-size: 14px;
            text-shadow: 2px 2px 0 #000;
            margin-bottom: 30px;
        }
        form { 
            background: #2a2a4a; /* Kontainer lebih gelap */
            padding: 25px; 
            border-radius: 8px; 
            box-shadow: 4px 4px 0 #0f0f1d;
            border: 2px solid #555588;
        }
        label { 
            display: block; 
            margin-top: 15px; 
            font-weight: bold; 
            color: #f0f0f0;
        }
        input[type="text"], input[type="file"] { 
            width: 100%; 
            padding: 10px; 
            margin-top: 5px; 
            border: 2px solid #555588; 
            border-radius: 4px; 
            box-sizing: border-box; 
            font-family: 'Press Start 2P', cursive;
            font-size: 8px;
            background-color: #1a1a2e;
            color: #cc77ff;
            box-shadow: 2px 2px 0 #000;
        }
        input[type="file"] {
            padding: 5px;
        }
        button { 
            font-family: 'Press Start 2P', cursive;
            font-size: 10px;
            background-color: #ff80ab; /* Tombol Pink */
            color: #000; 
            padding: 12px 15px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            margin-top: 25px; 
            box-shadow: 3px 3px 0 #aa44ff; /* Efek shadow ungu */
            transition: 0.1s;
        }
        button:hover { 
            background-color: #ff4081; 
            box-shadow: 2px 2px 0 #aa44ff;
        }
        .alert { 
            padding: 15px; 
            border-radius: 4px; 
            margin-bottom: 20px; 
            text-align: center;
            border: 2px solid;
            background-color: rgba(255, 64, 129, 0.1); /* Pink transparan */
            color: #ff80ab;
            box-shadow: 2px 2px 0 #000;
        }
        .alert-error {
            border-color: #ff0000;
            color: #ff0000;
            background-color: rgba(255, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <h1>🌟 COQBOOTH ADMIN UPLOADER 🌟</h1>
    
    <?php if ($message): ?>
        <div class="alert <?= strpos($message, '❌') !== FALSE ? 'alert-error' : '' ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <label for="frame_image">File Gambar Frame (PNG/JPG):</label>
        <input type="file" id="frame_image" name="frame_image" accept="image/*" required>

        <label for="frame_name">Nama Frame:</label>
        <input type="text" id="frame_name" name="frame_name" required>

        <label for="frame_keyword">Kata Kunci Pencarian (ex: cute, retro, pastel):</label>
        <input type="text" id="frame_keyword" name="frame_keyword" required>

        <button type="submit">UPLOAD & LIHAT HASIL</button>
    </form>
</body>
</html>