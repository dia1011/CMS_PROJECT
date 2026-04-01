<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'connect.php';

// Check if the user is logged in
if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$userId = $_SESSION["id"]; // Get logged-in user's ID
$blogId = isset($_POST['blog_id']) ? $_POST['blog_id'] : null; // Get blog_id from POST

if ($blogId === null) {
    echo json_encode(['success' => false, 'message' => 'Blog ID is required']);
    exit;
}

//Check if the user has already liked the blog
$sql_check_like = "SELECT * FROM likes WHERE blog_id = ? AND user_id = ? AND likes = 1";
$stmt_check_like = $conn->prepare($sql_check_like);
$stmt_check_like->bind_param("ii", $blogId, $userId);
$stmt_check_like->execute();
$like_result = $stmt_check_like->get_result();
$liked = $like_result->num_rows > 0; // True if the user has liked the post, else false

// Set the button text and color based on the like status
$buttonText = $liked ? "❤️ Liked" : "👍 Like";
$buttonColor = $liked ? "#28a745" : "#007bff";

if ($result->num_rows > 0) {
    // User has already liked the blog, you can return a response if needed
    echo json_encode(['success' => false, 'message' => 'You have already liked this post']);
} else {
    // Insert a new like
    $sql_insert = "INSERT INTO likes (blog_id, user_id, likes) VALUES (?, ?, '1')";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("ii", $blogId, $userId);

    if ($stmt_insert->execute()) {
        // Successfully liked the post
        echo json_encode(['success' => true]);
    } else {
        // Error during insertion
        echo json_encode(['success' => false, 'message' => 'Failed to like the post']);
    }
}

// Close the prepared statements and connection
$stmt_check->close();
$stmt_insert->close();
$conn->close();
?>
