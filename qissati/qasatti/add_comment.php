<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $story_id = intval($_POST['story_id']);
    $comment_text = trim($_POST['comment_text']);

    if ($comment_text !== '') {
        $stmt = $conn->prepare("INSERT INTO comments (story_id, comment_text, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("is", $story_id, $comment_text);
        $stmt->execute();
    }

    header("Location: story.php?story_id=" . $story_id);
    exit;
}
?>
