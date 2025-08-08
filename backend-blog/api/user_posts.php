<?php
include '../connection.php';

header("Content-Type: application/json");

// Read user_id from query string
if (!isset($_GET['user_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "user_id is required"
    ]);
    exit;
}

$user_id = (int) $_GET['user_id']; 
$sql = "SELECT id, title, content, user_id
        FROM posts
        WHERE user_id = $user_id
        ORDER BY id DESC
        LIMIT 10";

$result = $mysqli->query($sql);

$posts = [];
while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}

echo json_encode([
    "status" => "success",
    "message" => "User posts retrieved",
    "data" => $posts
]);
?>
