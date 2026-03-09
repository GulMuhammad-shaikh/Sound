<?php 
include 'config.php'; 

// Redirect if not logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// SQL JOIN: Get song details for songs found in the user's favorites table
$query = "SELECT s.* FROM songs s 
          JOIN favorites f ON s.id = f.song_id 
          WHERE f.user_id = $user_id 
          ORDER BY f.created_at DESC";
$res = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sound | Liked Songs</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Reusing your premium styling */
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
        body{background:#121212;color:#fff; min-height: 100vh;}
        
        .navbar{
            display:flex; justify-content:space-between; align-items:center;
            padding:16px 55px; position:fixed; top:0; width:100%; z-index:1000;
            background:rgba(18,18,18,0.85); backdrop-filter: blur(12px);
            border-bottom:1px solid rgba(255,255,255,0.05);
        }
        .navbar a{ color:#cfcfcf; text-decoration:none; margin-left:26px; font-weight:500; }
        .logo{ font-size:1.6rem; font-weight:700; color:#1db954; }

        .header-area { padding: 120px 50px 30px; }
        .header-area h2 { font-size: 2.5rem; border-left: 5px solid #1db954; padding-left: 15px; }

        .container{padding: 0 50px 50px;}
        .cards{display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:25px;}
        .card{ background:#1e1e1e; border-radius:12px; overflow:hidden; transition: 0.3s; border: 1px solid rgba(255,255,255,0.05); position: relative;}
        .card:hover{ transform: translateY(-8px); border-color: #1db954; }
        .card img{ width:100%; height:200px; object-fit:cover; }
        .card-body{padding:15px;}
        .card-body h3{font-size:1rem; color: #fff;}
        .card-body p{font-size:0.8rem; color:#aaa;}

        .remove-btn {
            position: absolute; top: 10px; right: 10px;
            background: rgba(255, 75, 75, 0.8); border: none; color: white;
            width: 30px; height: 30px; border-radius: 50%; cursor: pointer; transition: 0.3s;
        }
        .remove-btn:hover { background: #ff4b4b; transform: scale(1.1); }
        
        body::before{
            content:""; position:fixed; inset:0; z-index:-2;
            background: radial-gradient(circle at 20% 30%, rgba(29,185,84,0.1), transparent 40%);
        }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="logo">Sound</div>
        <div class="nav-right">
            <a href="index.php">Home</a>
            <a href="songs.php">Library</a>
            <a href="favorites.php" style="color:#1db954;">Liked Songs</a>
            <a href="logout.php"><i class="fa fa-sign-out-alt"></i></a>
        </div>
    </div>

    <div class="header-area">
        <h2>❤ Your Liked Songs</h2>
    </div>

    <div class="container">
        <div class="cards">
            <?php if($res && $res->num_rows > 0): ?>
                <?php while($s = $res->fetch_assoc()): ?>
                    <div class="card" id="song-card-<?= $s['id'] ?>">
                        <button class="remove-btn" onclick="removeLike(<?= $s['id'] ?>)">×</button>
                        <a href="play.php?id=<?= $s['id'] ?>">
                            <img src="images/<?= $s['image'] ?>" alt="Cover">
                        </a>
                        <div class="card-body">
                            <h3><?= htmlspecialchars($s['title']) ?></h3>
                            <p><?= htmlspecialchars($s['singer']) ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align: center; grid-column: 1/-1; padding-top: 50px;">
                    <i class="fa-regular fa-heart" style="font-size: 4rem; color: #333;"></i>
                    <p style="margin-top: 20px; color: #888;">You haven't liked any songs yet.</p>
                    <a href="songs.php" style="color: #1db954; text-decoration: none; display: inline-block; margin-top: 10px;">Go to Library</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function removeLike(id) {
            if(confirm("Remove this song from your favorites?")) {
                fetch('toggle_like.php?id=' + id)
                .then(res => res.json())
                .then(data => {
                    if(data.status === 'removed') {
                        document.getElementById('song-card-' + id).remove();
                    }
                });
            }
        }
    </script>
</body>
</html>