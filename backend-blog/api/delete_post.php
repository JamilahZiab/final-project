<?php
include '../connection.php';

header("Content-Type: application/json");

if (!isset($_GET['post_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "post_id is required"
    ]);
    exit;
}

$post_id = (int) $_GET['post_id'];

if ($post_id <= 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid post_id"
    ]);
    exit;
}

$sql = "DELETE FROM posts WHERE id = $post_id";

$result = $mysqli->query($sql);

if ($result) {
    echo json_encode([
        "status" => "success",
        "message" => "Post deleted successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to delete post"
    ]);
}
?>
