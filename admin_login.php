<?php
include 'config.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string(trim($_POST['username']));
    $password = $_POST['password'];

    $res = $conn->query("SELECT id, password FROM admins WHERE username='$username'");
    if ($res->num_rows === 1) {
        $row = $res->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            header('Location: admin_dashboard.php');
            exit;
        } else {
            $msg = "Invalid credentials.";
        }
    } else {
        $msg = "No such admin.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | Sound</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
* {margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif;}

body {
    background: linear-gradient(135deg, #0d0d0d, #1a1a1a);
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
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

/* Container */
.container {
    background-color: #1e1e1e;
    padding: 45px 35px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.6);
    width: 350px;
    text-align: center;
    position: relative;
}

/* Logo / Title */
h2 {
    margin-bottom: 30px;
    color: #1db954;
    font-size: 1.8rem;
    letter-spacing: 1px;
    text-shadow: 0 0 10px rgba(29,185,84,0.6);
}

/* Input Fields */
form input {
    width: 100%;
    padding: 12px 15px;
    margin: 12px 0;
    border-radius: 8px;
    border: none;
    outline: none;
    background-color: #2a2a2a;
    color: #fff;
    transition: 0.3s;
}
form input:focus {
    background-color: #333;
    box-shadow: 0 0 5px #1db954;
}
form input::placeholder {
    color: #888;
}

/* Button */
button {
    width: 100%;
    padding: 12px 15px;
    margin-top: 20px;
    border: none;
    border-radius: 8px;
    background-color: #1db954;
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    transition: all 0.3s ease;
}
button:hover {
    background-color: #17a64a;
    transform: scale(1.03);
}

/* Error Message */
.msg {
    color: #ff4b4b;
    margin-bottom: 15px;
    font-weight: 500;
}

/* Responsive */
@media(max-width:480px){
    .container { width: 90%; padding: 35px 25px; }
    h2 { font-size: 1.5rem; }
    button { font-size: 0.95rem; }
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
<body>
<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">Sound</div>
    <div>
        <a href="index.php">Home</a>
        <a href="songs.php">Songs</a>
        <a href="register.php">Register</a>
    </div>
</div>
<div class="container">
    <h2>🔑 Admin Login</h2>

    <?php if($msg) echo "<p class='msg'>$msg</p>"; ?>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
