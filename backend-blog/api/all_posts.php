<?php
include '../connection.php';  

header("Content-Type: application/json");

$sql = "SELECT posts.id, posts.title, posts.content, posts.user_id, 
        (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id) AS comment_count
        FROM posts
        ORDER BY posts.id DESC";

$result = $mysqli->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        "status" => "failed",
        "message" => "Database query error"
    ]);
    exit;
}

$posts = [];

while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}

echo json_encode([
    "status" => "success",
    "message" => "All posts retrieved",
    "data" => $posts
]);
?>
