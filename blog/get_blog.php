<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $blog_id = intval($_POST['id']);
    $response = [];

    // Fetch blog
    $blog_result = $conn->query("SELECT * FROM blogs WHERE id = $blog_id");
    if ($blog = $blog_result->fetch_assoc()) {
        $response['heading'] = $blog['heading'];
        $response['image'] = $blog['image'];
        $response['content'] = $blog['content'];

        // Fetch likes
        $like_result = $conn->query("SELECT COUNT(*) AS like_count FROM blog_likes WHERE blog_id = $blog_id");
        $like_data = $like_result->fetch_assoc();
        $response['like_count'] = $like_data['like_count'];

        // Fetch comments
        $comments = [];
        $comment_result = $conn->query("SELECT user_name, comment FROM blog_comments WHERE blog_id = $blog_id");
        while ($comment = $comment_result->fetch_assoc()) {
            $comments[] = $comment;
        }
        $response['comments'] = $comments;

        echo json_encode($response);
    } else {
        echo json_encode(['error' => 'Blog not found.']);
    }
}
?>
