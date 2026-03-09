<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sound | Home</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#121212;color:#fff;}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:16px 55px;
    position:fixed;
    top:0;
    width:100%;
    z-index:1000;

    background:rgba(18,18,18,0.75);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    border-bottom:1px solid rgba(255,255,255,0.05);
}

.navbar a{
    color:#cfcfcf;
    text-decoration:none;
    margin-left:26px;
    font-weight:500;
    position:relative;
    transition:.3s;
}

.navbar a::after{
    content:"";
    position:absolute;
    left:0;
    bottom:-6px;
    width:0%;
    height:2px;
    background:#1db954;
    transition:.3s;
}

.navbar a:hover{
    color:#1db954;
}
.navbar a:hover::after{
    width:100%;
}

.logo{
    font-size:1.6rem;
    font-weight:700;
    color:#1db954;
    text-shadow:0 0 15px rgba(29,185,84,.4);
}
.nav-right{
    display:flex;
    align-items:center;
    gap:16px;
}

.user-name{
    display:flex;
    align-items:center;
    gap:8px;
    color:#1db954;
    font-weight:600;
    background:rgba(29,185,84,.15);
    padding:6px 14px;
    border-radius:20px;
    box-shadow:0 0 10px rgba(29,185,84,.35);
}

.logout-btn{
    background:linear-gradient(135deg,#ff4b4b,#ff0000);
    color:#fff !important;
    padding:7px 14px;
    border-radius:50%;
    box-shadow:0 0 12px rgba(255,75,75,.6);
    transition:.3s;
}
.logout-btn:hover{
    transform:scale(1.1);
    box-shadow:0 0 18px rgba(255,75,75,.9);
}

/* HERO */
.hero{
height:70vh;
background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),url('images/music_bg.jpg') center/cover no-repeat;
display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;padding-top:70px;
}
.hero h1{font-size:3rem;margin-bottom:15px;}
.hero p{color:#ccc;margin-bottom:20px;font-size:1.2rem;}
.hero a{
background:#1db954;color:#fff;padding:12px 30px;border-radius:25px;text-decoration:none;font-weight:600;
transition:0.3s;
}
.hero a:hover{background:#17a64a;}

/* SECTION */
.section{padding:50px 50px 30px;}
.section h2{
font-size:2rem;margin-bottom:25px;color:#fff;
border-left:4px solid #1db954;
padding-left:10px;
}

/* CARDS */
.cards{display:flex;gap:20px;flex-wrap:wrap;justify-content:center;}
.card{
background:#1e1e1e;width:200px;border-radius:10px;
overflow:hidden;position:relative;
transition:transform 0.3s, box-shadow 0.3s;
cursor:pointer;
}
.card:hover{
transform:translateY(-8px) scale(1.05);
box-shadow:0 0 15px rgba(29,185,84,.35),0 20px 40px rgba(0,0,0,.7);
}
.card img{width:100%;height:200px;object-fit:cover;}
.card-body{padding:12px;}
.card-body h3{font-size:1.05rem;transition:0.3s;}
.card-body h3:hover{
color:#1db954;
text-shadow:0 0 10px rgba(29,185,84,0.5);
}
.card-body p{font-size:.85rem;color:#aaa;}

/* PLAY BUTTON */
.play-btn{
position:absolute;bottom:15px;right:15px;
background:#1db954;border:none;color:#fff;
border-radius:50%;padding:12px;font-size:1.2rem;cursor:pointer;
transition:all 0.3s, transform 0.2s;
opacity:0;
}
.card:hover .play-btn{opacity:1; transform:scale(1.05);}
.play-btn:hover{background:#17a64a; transform:scale(1.1);}
.card.playing::after{
content:'';position:absolute;inset:0;border-radius:10px;
border:2px solid #1db954;
animation:pulse 1.5s infinite;
}
@keyframes pulse{50%{opacity:.3;}}

/* AUDIO */
audio{display:none;}

/* FOOTER */
footer{
text-align:center;
padding:25px 20px;
background:#181818;
color:#aaa;
box-shadow:0 -2px 10px rgba(0,0,0,.6);
margin-top:50px;
}
footer .small{font-size:.85rem;color:#666;margin-top:5px;}

/* RESPONSIVE */
@media(max-width:768px){.cards{justify-content:center;}.navbar{padding:15px 20px}.hero h1{font-size:2.2rem;}}
@media(max-width:480px){.hero h1{font-size:1.8rem}.hero p{font-size:1rem}.card{width:90%;}.card img{height:180px;}.play-btn{padding:14px;font-size:1.4rem;}}
/* Card hover effect */
.card {
    background:#1e1e1e;
    border-radius:10px;
    overflow:hidden;
    width:200px;
    position:relative;
    transition: transform 0.3s, box-shadow 0.3s;
    cursor:pointer;
}

.card:hover {
    transform: translateY(-5px) scale(1.03);
    box-shadow: 0 10px 25px rgba(0, 219, 84, 0.5); /* green glow */
}

/* Image hover zoom */
.card img {
    width:100%;
    height:200px;
    object-fit:cover;
    transition: transform 0.3s;
}

.card:hover img {
    transform: scale(1.05);
}

/* Title hover effect */
.card-body h3 {
    font-size:1.1rem;
    margin-bottom:5px;
    transition: color 0.3s, text-shadow 0.3s;
    position:relative;
}

.card-body h3:hover {
    color:#1db954; /* green */
    text-shadow:0 0 10px rgba(29,185,84,0.5);
}

/* Optional: underline slide animation */
.card-body h3::after {
    content:"";
    position:absolute;
    left:0; bottom:0;
    height:2px;
    width:0;
    background:#1db954;
    transition:0.3s;
}

.card-body h3:hover::after {
    width:100%;
}
/* ===== PREMIUM ANIMATED BACKGROUND ===== */
body::before{
content:"";
position:fixed;
inset:0;
background:
radial-gradient(circle at 20% 30%, rgba(29,185,84,.12), transparent 40%),
radial-gradient(circle at 80% 70%, rgba(30,215,96,.15), transparent 40%);
animation:bgMove 12s linear infinite;
z-index:-2;
}
@keyframes bgMove{
0%{background-position:0% 0%,100% 100%}
50%{background-position:100% 0%,0% 100%}
100%{background-position:0% 0%,100% 100%}
}
</style>
</head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<body>
<div class="navbar">
    <div class="logo">Sound</div>

    <div class="nav-right">
        <a href="index.php">Home</a>
        <a href="songs.php">Songs</a>

        <?php if(isset($_SESSION['user_id'])): ?>
            <span class="user-name">
                <i class="fa fa-user"></i>
                <?= htmlspecialchars($_SESSION['user_name']) ?>
            </span>

            <a href="logout.php" class="logout-btn">
                <i class="fa fa-sign-out-alt"></i>
            </a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>

        <a href="admin_login.php">Admin</a>
    </div>
</div>


<div class="hero">
<h1>🎵 Discover Your Next Favorite Track 🎶</h1>
<p>Stream millions of songs with high-quality audio and explore new releases every day.</p>
<a href="songs.php">Explore Songs</a>
</div>

<?php
function renderSection($title,$type,$conn){
echo "<div class='section'><h2>$title</h2><div class='cards'>";
$res=mysqli_query($conn,"SELECT * FROM songs WHERE section_type='$type' ORDER BY id DESC LIMIT 8");
if(mysqli_num_rows($res)>0){
while($s=mysqli_fetch_assoc($res)){
$img=$s['image']?'images/'.$s['image']:'images/default_song.jpg';
$singer=$s['singer']?$s['singer']:'Unknown Artist';
echo "<div class='card'>
<img src='$img'>
<div class='card-body'>
<h3>".htmlspecialchars($s['title'])."</h3>
<p>$singer</p>
</div>
<button class='play-btn' onclick='playSong(this)'>▶</button>
<audio src='{$s['file_path']}'></audio>
</div>";
}
}else{
echo "<p style='color:#ccc'>No songs available</p>";
}
echo "</div></div>";
}

renderSection("💖 New Releases","new_release",$conn);
renderSection("🔥 Trending","trending",$conn);
renderSection("🎧 Rap","rap",$conn);
renderSection("😢 Sad Songs","sad",$conn);
renderSection("🎵 English Songs","english",$conn);
?>

<footer>
<p>© <?= date('Y'); ?> Sound • All Rights Reserved</p>
<p class="small">Made with 💚 for Music Lovers</p>
</footer>
<script>
let currentAudio = null;
let currentBtn = null;
let currentCard = null;

function toggleSong(audio, btn, card){
    if(currentAudio === audio){
        // Same song toggle
        if(audio.paused){
            audio.play();
            btn.innerHTML = "❚❚";
            card.classList.add("playing");
        } else {
            audio.pause();
            btn.innerHTML = "▶";
            card.classList.remove("playing");
        }
        return;
    }

    // Stop previous
    if(currentAudio && currentAudio !== audio){
        currentAudio.pause();
        currentAudio.currentTime = 0;
        currentBtn.innerHTML = "▶";
        currentCard.classList.remove("playing");
    }

    // Play new song
    audio.play();
    btn.innerHTML = "❚❚";
    card.classList.add("playing");

    currentAudio = audio;
    currentBtn = btn;
    currentCard = card;

    audio.onended = ()=>{
        btn.innerHTML = "▶";
        card.classList.remove("playing");
        if(currentAudio === audio){
            currentAudio = null;
            currentBtn = null;
            currentCard = null;
        }
    }
}

// For button click
function playSong(btn){
    const card = btn.closest(".card");
    const audio = card.querySelector("audio");
    toggleSong(audio, btn, card);
}

// For card click (title/image)
document.querySelectorAll(".card").forEach(card=>{
    card.addEventListener("click", e=>{
        // Prevent double trigger if play button clicked
        if(e.target.classList.contains("play-btn")) return;

        const audio = card.querySelector("audio");
        const btn = card.querySelector(".play-btn");
        toggleSong(audio, btn, card);
    });
});
</script>

</body>
</html>
