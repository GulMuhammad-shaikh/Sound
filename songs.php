<?php 
include 'config.php'; 

// 1. Search Logic
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

// 2. Fetch Songs with "Liked" status for the current user
$query = "SELECT s.*, (SELECT COUNT(*) FROM favorites f WHERE f.song_id = s.id AND f.user_id = $user_id) as liked 
          FROM songs s 
          WHERE s.title LIKE '%$search%' OR s.singer LIKE '%$search%' 
          ORDER BY s.id DESC";
$res = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sound | Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
        body{background:#121212;color:#fff; min-height: 100vh; display: flex; flex-direction: column;}
        
        /* NAVBAR */
        .navbar{
            display:flex; justify-content:space-between; align-items:center;
            padding:16px 55px; position:fixed; top:0; width:100%; z-index:1000;
            background:rgba(18,18,18,0.85); backdrop-filter: blur(12px);
            border-bottom:1px solid rgba(255,255,255,0.05);
        }
        .navbar a{ color:#cfcfcf; text-decoration:none; margin-left:26px; font-weight:500; transition:.3s; }
        .navbar a:hover{ color:#1db954; }
        .logo{ font-size:1.6rem; font-weight:700; color:#1db954; text-shadow:0 0 15px rgba(29,185,84,.4); }
        .nav-right{ display:flex; align-items:center; gap:16px; }
        .user-name{ color:#1db954; font-weight:600; background:rgba(29,185,84,.15); padding:6px 14px; border-radius:20px; }

        /* CONTENT WRAPPER */
        .main-content { flex: 1; }

        /* SEARCH SECTION */
        .search-container { padding: 120px 50px 20px; text-align: center; }
        .search-box { max-width: 500px; margin: auto; display: flex; gap: 10px; }
        .search-box input {
            flex: 1; padding: 12px 20px; border-radius: 25px; border: 1px solid #333;
            background: #1e1e1e; color: white; outline: none; transition: 0.3s;
        }
        .search-box input:focus { border-color: #1db954; box-shadow: 0 0 10px rgba(29,185,84,0.3); }
        .search-box button {
            padding: 10px 25px; border-radius: 25px; border: none;
            background: #1db954; color: white; font-weight: 600; cursor: pointer; transition: 0.3s;
        }
        .search-box button:hover { background: #17a64a; transform: scale(1.05); }

        /* CARDS GRID */
        .container{padding: 20px 50px 50px;}
        .cards{display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:25px;}
        .card{
            background:#1e1e1e; border-radius:12px; overflow:hidden;
            position:relative; transition: 0.3s; border: 1px solid rgba(255,255,255,0.05);
        }
        .card:hover{ transform: translateY(-8px); border-color: #1db954; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .card img{ width:100%; height:200px; object-fit:cover; }
        .card-body{padding:15px;}
        .card-body h3{font-size:1rem; margin-bottom:5px; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;}
        .card-body p{font-size:0.8rem; color:#aaa;}

        /* ACTIONS */
        .actions { display: flex; justify-content: space-between; align-items: center; margin-top: 15px; }
        .play-btn {
            background:#1db954; border:none; color:#fff; border-radius:50%;
            width: 38px; height: 38px; cursor:pointer; transition: 0.3s; font-size: 0.9rem;
        }
        .play-btn:hover { transform: scale(1.1); background: #17a64a; }
        .like-btn { background: none; border: none; color: #555; cursor: pointer; font-size: 1.2rem; transition: 0.3s; }
        .like-btn.active { color: #1db954; }

        /* FOOTER */
        footer {
            background: #000;
            padding: 40px 55px;
            margin-top: 50px;
            border-top: 1px solid rgba(255,255,255,0.05);
            text-align: center;
        }
        .footer-logo { font-size: 1.5rem; font-weight: 700; color: #1db954; margin-bottom: 10px; }
        .footer-links { margin: 20px 0; }
        .footer-links a { color: #888; text-decoration: none; margin: 0 15px; font-size: 0.9rem; transition: 0.3s; }
        .footer-links a:hover { color: #fff; }
        .copyright { color: #555; font-size: 0.8rem; }

        /* ANIMATED BACKGROUND */
        body::before{
            content:""; position:fixed; inset:0; z-index:-2;
            background: radial-gradient(circle at 20% 30%, rgba(29,185,84,.08), transparent 40%),
                        radial-gradient(circle at 80% 70%, rgba(30,215,96,.1), transparent 40%);
            animation:bgMove 12s linear infinite;
        }
        @keyframes bgMove{ 0%,100%{background-position:0% 0%} 50%{background-position:100% 100%} }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="logo">Sound</div>
        <div class="nav-right">
            <a href="index.php">Home</a>
            <a href="favorites.php">Liked Songs</a>
            <a href="songs.php">Songs</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <span class="user-name">
                    <i class="fa fa-user"></i> <?= htmlspecialchars($_SESSION['user_name']) ?>
                </span>
                <a href="logout.php"><i class="fa fa-sign-out-alt"></i></a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="main-content">
        <div class="search-container">
            <h2>🎧 Find your vibe</h2>
            <form class="search-box" method="GET" action="songs.php">
                <input type="text" name="search" placeholder="Search title or artist..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit">Search</button>
            </form>
        </div>

        <div class="container">
            <div class="cards">
                <?php if($res && $res->num_rows > 0): ?>
                    <?php while($s = $res->fetch_assoc()): ?>
                        <div class="card">
                            <a href="play.php?id=<?= $s['id'] ?>">
                                <img src="images/<?= !empty($s['image']) ? $s['image'] : 'default_song.jpg' ?>" alt="Cover">
                            </a>
                            <div class="card-body">
                                <h3><?= htmlspecialchars($s['title']) ?></h3>
                                <p><?= htmlspecialchars($s['singer']) ?></p>
                                
                                <div class="actions">
                                    <?php if(isset($_SESSION['user_id'])): ?>
                                        <button class="play-btn" onclick="playAudio('<?= $s['file_path'] ?>', this, event)">▶</button>
                                        <button class="like-btn <?= $s['liked'] ? 'active' : '' ?>" onclick="toggleLike(<?= $s['id'] ?>, this)">
                                            <i class="fa<?= $s['liked'] ? 's' : 'r' ?> fa-heart"></i>
                                        </button>
                                    <?php else: ?>
                                        <a href="login.php" style="color:#1db954; font-size:0.75rem; text-decoration:none; font-weight:600;">LOGIN TO PLAY AUDIO</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <audio src="<?= $s['file_path'] ?>"></audio>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
                        <p style="color: #666;">No results found for "<?= htmlspecialchars($search) ?>"</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-logo">Sound</div>
        <div class="footer-links">
            <a href="index.php">Home</a>
            <a href="songs.php">Library</a>
            <a href="#">About Us</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Contact</a>
        </div>
        <p class="copyright">&copy; <?= date("Y") ?> Sound Stream. All rights reserved.</p>
    </footer>
    <script>
        let currentAudio = null;
        let currentBtn = null;

        function playAudio(path, btn, event) {
            event.stopPropagation();
            const audio = btn.closest('.card').querySelector('audio');

            if(currentAudio && currentAudio !== audio) {
                currentAudio.pause();
                currentBtn.innerHTML = "▶";
            }

            if(audio.paused) {
                audio.play();
                btn.innerHTML = "❚❚";
            } else {
                audio.pause();
                btn.innerHTML = "▶";
            }

            currentAudio = audio;
            currentBtn = btn;
        }

        function toggleLike(id, btn) {
            fetch('toggle_like.php?id=' + id)
            .then(res => res.json())
            .then(data => {
                const icon = btn.querySelector('i');
                if(data.status === 'added') {
                    btn.classList.add('active');
                    icon.classList.replace('far', 'fas');
                } else {
                    btn.classList.remove('active');
                    icon.classList.replace('fas', 'far');
                }
            })
            .catch(err => console.error("Login required or error occurred"));
        }
    </script>
</body>
</html>