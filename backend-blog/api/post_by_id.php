<?php
include '../connection.php';

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Post ID is required"
    ]);
    exit;
}

$postId = intval($data['id']);

$postResult = $mysqli->query("SELECT id, title, content, user_id FROM posts WHERE id = $postId");
$post = $postResult->fetch_assoc();

$commentsResult = $mysqli->query("SELECT id, content, user_id, post_id FROM comments  WHERE post_id = $postId ORDER BY id DESC LIMIT 15");

$comments = [];
while ($row = $commentsResult->fetch_assoc()) {
    $comments[] = $row;
}

echo json_encode([
    "status" => "success",
    "message" => "Post retrieved successfully",
    "data" => [
        "post" => $post,
        "comments" => $comments
    ]
]);
?>
