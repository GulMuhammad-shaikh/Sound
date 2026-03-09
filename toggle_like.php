<?php
include 'config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$song_id = intval($_GET['id']);

$check = $conn->query("SELECT * FROM favorites WHERE user_id = $user_id AND song_id = $song_id");

if ($check->num_rows > 0) {
    $conn->query("DELETE FROM favorites WHERE user_id = $user_id AND song_id = $song_id");
    echo json_encode(['status' => 'removed']);
} else {
    $conn->query("INSERT INTO favorites (user_id, song_id) VALUES ($user_id, $song_id)");
    echo json_encode(['status' => 'added']);
}
?>