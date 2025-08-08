<?php
include '../connection.php';

header("Content-Type: application/json");

if (!isset($_GET['comment_id']) || !isset($_GET['content'])) {
    echo json_encode([
        "status" => "error",
        "message" => "comment_id and content are required"
    ]);
    exit;
}

$comment_id = (int) $_GET['comment_id']; 
$content = $_GET['content'];
$statement = $mysqli->prepare("UPDATE comments SET content = ? WHERE id = ?");
$statement->bind_param("si", $content, $comment_id);
$statement->execute();

echo json_encode([
    "status" => "success",
    "message" => "Comment updated successfully"
]);
?>
