<?php
include 'config.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

$res = $conn->query("SELECT * FROM songs ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Sound </title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#121212;color:#fff;}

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

table{
    width:100%;
    border-collapse:collapse;
    background:#1a1a1a;
    border-radius:10px;
    overflow:hidden;
}
th,td{padding:12px 14px;font-size:0.95rem;}
th{background:#1e1e1e;color:#1db954;text-align:left;}
tr{border-bottom:1px solid #2a2a2a;}
tr:hover{background:#222;}

.song-img{
    width:50px;
    height:50px;
    object-fit:cover;
    border-radius:6px;
}

.actions{
    white-space:nowrap;
}
.actions a{
    text-decoration:none;
    padding:6px 10px;
    border-radius:5px;
    color:#fff;
    font-size:0.85rem;
    margin-right:6px;
    display:inline-block;
}

.edit{background:#1db954;}
.edit:hover{background:#17a64a;}

.delete{background:#ff4b4b;}
.delete:hover{background:#e03b3b;}

.badge{
    padding:4px 8px;
    border-radius:12px;
    font-size:0.75rem;
    background:#333;
}

.empty{
    text-align:center;
    padding:20px;
    color:#aaa;
}

@media(max-width:768px){
    .container{padding:120px 15px;}
    table{font-size:0.85rem;}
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
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="add_song.php">Add Song</a>
        <a href="logout.php">Log Out</a>
    </div>
</div>

<div class="container">
    <h2>🎛 Admin Dashboard</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Cover</th>
            <th>Title</th>
            <th>Singer</th>
            <th>Section</th>
            <th>File</th>
            <th>Actions</th>
        </tr>

        <?php if($res && $res->num_rows > 0): ?>
            <?php while($r = $res->fetch_assoc()): ?>
            <tr>
                <td><?= $r['id'] ?></td>

                <td>
                    <img class="song-img"
                         src="images/<?= !empty($r['image']) ? htmlspecialchars($r['image']) : 'myimages.jpg' ?>">
                </td>

                <td><?= htmlspecialchars($r['title']) ?></td>
                <td><?= htmlspecialchars($r['singer'] ?? 'Unknown') ?></td>

                <td>
                    <span class="badge">
                        <?= htmlspecialchars($r['section_type'] ?? 'not-set') ?>
                    </span>
                </td>

                <td><?= htmlspecialchars(basename($r['file_path'])) ?></td>

                <!-- ✅ ACTIONS FIXED -->
                <td class="actions">
                    <a href="edit_song.php?id=<?= $r['id'] ?>" class="edit">✏ Edit</a>
                    <a href="delete_song.php?id=<?= $r['id'] ?>" class="delete"
                       onclick="return confirm('Delete this song?')">🗑 Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="empty">No songs added yet</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
