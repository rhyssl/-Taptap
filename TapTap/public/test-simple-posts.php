<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Simple Posts Test</h1>";

if (!isset($_SESSION['user_id'])) {
    echo "<p style='color:red'>Not logged in! <a href='index.php?url=auth/login'>Login</a></p>";
    exit();
}

echo "<p>Welcome! User ID: " . $_SESSION['user_id'] . "</p>";
echo "<p>Username: " . $_SESSION['username'] . "</p>";

// Try direct database query
try {
    require_once '../config/bootstrap.php';
    $db = Database::getInstance()->getConnection();
    
    $stmt = $db->prepare("SELECT * FROM posts ORDER BY created_at DESC LIMIT 10");
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Posts from Database:</h2>";
    if (count($posts) > 0) {
        echo "<ul>";
        foreach ($posts as $post) {
            echo "<li>Post ID: " . $post['id'] . " - " . htmlspecialchars($post['content']) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No posts found.</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>Database error: " . $e->getMessage() . "</p>";
}
?>