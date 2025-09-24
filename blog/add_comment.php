<?php
include 'config.php';

if (isset($_POST['blog_id']) && isset($_POST['user_name']) && isset($_POST['comment'])) {
    $blog_id = $_POST['blog_id'];
    $user_name = $conn->real_escape_string($_POST['user_name']);
    $comment = $conn->real_escape_string($_POST['comment']);

    // Insert the comment into the database
    $conn->query("INSERT INTO blog_comments (blog_id, user_name, comment) VALUES ($blog_id, '$user_name', '$comment')");

    $conn->close();

    // Redirect back to the blog post page
    header("Location: post.php?id=$blog_id");
}
?>
