<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['blog_id'])) {
    $blog_id = intval($_POST['blog_id']);

    // Check if the blog exists
    $blog_check = $conn->query("SELECT id FROM blogs WHERE id = $blog_id");
    if ($blog_check->num_rows > 0) {
        // Insert like record
        $conn->query("INSERT INTO blog_likes (blog_id) VALUES ($blog_id)");

        // Get updated like count
        $like_result = $conn->query("SELECT COUNT(*) AS like_count FROM blog_likes WHERE blog_id = $blog_id");
        $like_data = $like_result->fetch_assoc();

        // Return success response
        echo json_encode(['success' => true, 'like_count' => $like_data['like_count']]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Blog not found.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request.']);
}
?>
