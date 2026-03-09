<?php
include 'config.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name = $conn->real_escape_string(trim($_POST['name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = $_POST['password'];

    if(strlen($password) < 6){
        $msg = "Password must be at least 6 characters.";
    } else {
        $check = $conn->query("SELECT id FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            $msg = "Email already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $conn->query("INSERT INTO users (name,email,password) VALUES ('$name','$email','$hash')");
            header("Location: login.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sound | Register </title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}

body{
    min-height:100vh;
    background:
      radial-gradient(circle at top, #1db95422, transparent 40%),
      linear-gradient(180deg,#0f0f0f,#121212);
    color:#fff;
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

/* REGISTER BOX */
.wrapper{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding-top:80px;
}

.container{
    width:380px;
    background:rgba(30,30,30,.9);
    backdrop-filter:blur(15px);
    padding:40px 30px;
    border-radius:18px;
    box-shadow:0 20px 40px rgba(0,0,0,.6);
    text-align:center;
}

h2{
    margin-bottom:25px;
    color:#1db954;
}

.msg{
    background:#ff4b4b22;
    color:#ff6b6b;
    padding:8px;
    border-radius:6px;
    margin-bottom:15px;
    font-size:.9rem;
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

/* Logo / Title */
h2 {
    margin-bottom: 30px;
    color: #1db954;
    font-size: 1.8rem;
    letter-spacing: 1px;
    text-shadow: 0 0 10px rgba(29,185,84,0.6);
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

.extra{
    margin-top:20px;
    font-size:.9rem;
}
.extra a{
    color:#1db954;
    text-decoration:none;
}
.extra a:hover{text-decoration:underline}

/* MOBILE */
@media(max-width:480px){
    .navbar{padding:14px 20px}
    .container{width:90%}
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
        <a href="login.php">Login</a>
    </div>
</div>

<div class="wrapper">
    <div class="container">
        <h2>📝 Create Account</h2>

        <?php if($msg) echo "<div class='msg'>$msg</div>"; ?>

        <form method="post">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email address" required>
            <input type="password" name="password" placeholder="Password (min 6 chars)" required>
            <button type="submit">Register</button>
        </form>

        <div class="extra">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>
</div>

</body>
</html>
