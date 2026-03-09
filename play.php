<?php
include 'config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$res = $conn->query("SELECT * FROM songs WHERE id=$id");

if (!$res || $res->num_rows === 0) { 
    die("Song not found."); 
}

$s = $res->fetch_assoc();

// CLEAN PATH LOGIC
$db_file = trim($s['video_path']);
// Remove 'videos/' if it was typed into the database manually
$filename = str_replace('videos/', '', $db_file); 
$final_path = "videos/" . $filename;

$file_exists = file_exists($final_path);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sound | Playing <?= htmlspecialchars($s['title']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #0b0b0b; color: #fff; font-family: sans-serif; margin: 0; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .back-link { position: absolute; top: 20px; left: 20px; color: #1db954; text-decoration: none; font-weight: bold; z-index: 100; }
        .player-card { width: 90%; max-width: 900px; text-align: center; }
        
        /* Ensure video is clickable and responsive */
        video { 
            width: 100%; 
            border-radius: 12px; 
            background: #000; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.5); 
            border: 1px solid #333;
        }

        .info { margin-top: 20px; }
        .info h1 { color: #1db954; margin-bottom: 5px; }
        .info p { color: #888; }
        
        .error-box { color: #ff4b4b; border: 2px dashed #ff4b4b; padding: 20px; border-radius: 10px; background: rgba(255,0,0,0.05); }
        code { background: #222; padding: 3px 6px; color: #1db954; }
    </style>
</head>
<body>

    <a href="songs.php" class="back-link"><i class="fa fa-chevron-left"></i> Library</a>

    <div class="player-card">
        <?php if ($file_exists): ?>
            <video controls autoplay playsinline>
                <source src="<?= htmlspecialchars($final_path) ?>" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        <?php else: ?>
            <div class="error-box">
                <h3><i class="fa fa-times-circle"></i> File Missing</h3>
                <p>The code is looking for: <code><?= htmlspecialchars($final_path) ?></code></p>
                <p>Please ensure the file in your folder is named <b>exactly</b> like the code above.</p>
            </div>
        <?php endif; ?>

        <div class="info">
            <h1><?= htmlspecialchars($s['title']) ?></h1>
            <p><?= htmlspecialchars($s['singer']) ?></p>
        </div>
    </div>

</body>
</html>