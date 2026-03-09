<?php
include 'config.php';
$msg = '';

if (!isset($_GET['id'])) {
    header('Location: admin_dashboard.php');
    exit;
}

$id = (int)$_GET['id'];
$res = $conn->query("SELECT * FROM songs WHERE id=$id");
if ($res->num_rows === 0) {
    die("Song not found");
}
$song = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $conn->real_escape_string($_POST['title']);
    $singer = $conn->real_escape_string($_POST['singer']);
    $section_type = $_POST['section_type'];

    /* IMAGE */
    $image = $song['image'];
    if (!empty($_FILES['image']['name'])) {
        $image = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'images/'.$image);
    }

    /* AUDIO */
    $audio = $song['file_path'];
    if (!empty($_FILES['song_file']['name'])) {
        $audio_name = time().'_'.$_FILES['song_file']['name'];
        move_uploaded_file($_FILES['song_file']['tmp_name'], 'uploads/'.$audio_name);
        $audio = 'uploads/'.$audio_name;
    }

    /* VIDEO */
    $video = $song['video_path'];
    if (!empty($_FILES['video']['name'])) {
        $video_name = time().'_'.$_FILES['video']['name'];
        move_uploaded_file($_FILES['video']['tmp_name'], 'videos/'.$video_name);
        $video = 'videos/'.$video_name;
    }

    $conn->query("
        UPDATE songs SET
        title='$title',
        singer='$singer',
        section_type='$section_type',
        image='$image',
        file_path='$audio',
        video_path='$video'
        WHERE id=$id
    ");

    $msg = "✅ Song updated successfully";
    $song = $conn->query("SELECT * FROM songs WHERE id=$id")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Song</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins}
body{
background:#121212;color:#fff;
padding-top:80px;min-height:100vh;
overflow-x:hidden;
}
body::before{
content:"";
position:fixed;inset:0;
background:
radial-gradient(circle at 20% 30%, rgba(29,185,84,.15), transparent 40%),
radial-gradient(circle at 80% 70%, rgba(30,215,96,.15), transparent 40%);
animation:bg 12s linear infinite;
z-index:-1;
}
@keyframes bg{
0%{background-position:0 0,100% 100%}
50%{background-position:100% 0,0 100%}
100%{background-position:0 0,100% 100%}
}
/* Navbar */ .navbar{ display:flex; justify-content:space-between; align-items:center; padding:16px 55px; position:fixed; top:0; width:100%; z-index:1000; background:rgba(18,18,18,0.75); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom:1px solid rgba(255,255,255,0.05); } .navbar a{ color:#cfcfcf; text-decoration:none; margin-left:26px; font-weight:500; position:relative; transition:.3s; } .navbar a::after{ content:""; position:absolute; left:0; bottom:-6px; width:0%; height:2px; background:#1db954; transition:.3s; } .navbar a:hover{ color:#1db954; } .navbar a:hover::after{ width:100%; } .logo{ font-size:1.6rem; font-weight:700; color:#1db954; text-shadow:0 0 15px rgba(29,185,84,.4); }
.container{ max-width:500px; margin:auto; padding:25px; background: rgba(30,30,30,0.9); border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,0.5); }
h2{ text-align:center; margin-bottom:25px; color:#1db954; font-size:1.8rem; letter-spacing:1px; text-shadow:0 0 10px rgba(29,185,84,0.6); }
/* Form */ form{display:flex;flex-direction:column;gap:15px;} input, select{padding:12px 15px;border-radius:8px;border:none;background:#2a2a2a;color:#fff;outline:none;transition:0.3s;} input:focus, select:focus{background:#333;box-shadow:0 0 5px #1db954;}
input,select{
padding:11px;border-radius:8px;
border:none;background:#2a2a2a;color:#fff
}
img{width:100%;border-radius:8px}
button{ padding:12px 15px; border:none; border-radius:8px; background-color:#1db954; color:#fff; font-weight:600; cursor:pointer; font-size:1rem; transition: all 0.3s ease; }
button:hover{ background-color:#17a64a; transform: scale(1.03);}
.msg{text-align:center;color:#1db954;margin-bottom:8px}

</style>
</head>

<body>

<div class="navbar">
<a href="admin_dashboard.php">Dashboard</a>
<a href="logout.php">Logout</a>
</div>

<div class="container">
<h2>✏ Edit Song</h2>

<?php if($msg) echo "<p class='msg'>$msg</p>"; ?>

<form method="post" enctype="multipart/form-data">

<input type="text" name="title" value="<?= htmlspecialchars($song['title']) ?>" required>
<input type="text" name="singer" value="<?= htmlspecialchars($song['singer']) ?>" required>

<select name="section_type" required> <option value="">Select Section</option>
 <option value="new_release" <?= $song['section_type']=='new_release'?'selected':'' ?>>💖 New Releases</option>
  <option value="trending" <?= $song['section_type']=='trending'?'selected':'' ?>>🔥 Trending</option>
   <option value="rap" <?= $song['section_type']=='rap'?'selected':'' ?>>🎧 Rap</option>
    <option value="sad" <?= $song['section_type']=='sad'?'selected':'' ?>>😢 Sad Songs</option>
     <option value="english" <?= $song['section_type']=='english'?'selected':'' ?>>🎵 English Songs</option>
 </select>

<?php if($song['image']): ?>
<img src="images/<?= $song['image'] ?>">
<?php endif; ?>
<input type="file" name="image">

<?php if($song['file_path']): ?>
<p><?= basename($song['file_path']) ?></p>
<?php endif; ?>
<input type="file" name="song_file">

<?php if($song['video_path']): ?>
<p><?= basename($song['video_path']) ?></p>
<?php endif; ?>
<input type="file" name="video" accept="video/*">

<button>Update Song</button>
</form>
</div>

</body>
</html>
