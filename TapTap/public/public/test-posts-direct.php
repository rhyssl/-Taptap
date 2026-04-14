<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Direct Posts Test</h1>";

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    echo "<p style='color:red'>Not logged in! Session data:</p>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
    echo "<p><a href='index.php?url=auth/login'>Login</a></p>";
    exit();
}

echo "<p>✓ Logged in as User ID: " . $_SESSION['user_id'] . "</p>";
echo "<p>✓ Username: " . $_SESSION['username'] . "</p>";

// Try to load posts directly from database
try {
    require_once '../config/bootstrap.php';
    $db = Database::getInstance()->getConnection();
    
    // Get posts
    $stmt = $db->prepare("
        SELECT p.*, u.username, u.full_name, u.profile_image
        FROM posts p
        LEFT JOIN users u ON p.user_id = u.id
        ORDER BY p.created_at DESC
        LIMIT 20
    ");
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Posts Found: " . count($posts) . "</h2>";
    
    // Display posts
    foreach ($posts as $post) {
        echo "<div style='border:1px solid #ccc; margin:10px; padding:10px; border-radius:5px;'>";
        echo "<strong>" . htmlspecialchars($post['full_name']) . "</strong> (@{$post['username']})<br>";
        echo "<p>" . nl2br(htmlspecialchars($post['content'])) . "</p>";
        if ($post['image']) {
            echo "<img src='{$post['image']}' style='max-width:200px;'><br>";
        }
        echo "<small>" . $post['created_at'] . "</small>";
        echo "</div>";
    }
    
    // Add a simple form to create post
    echo "<hr>";
    echo "<h3>Create New Post</h3>";
    echo "<form method='POST' action='test-posts-direct.php'>";
    echo "<textarea name='content' rows='3' cols='50' placeholder='What\\'s on your mind?'></textarea><br>";
    echo "<button type='submit'>Post</button>";
    echo "</form>";
    
    // Handle post creation
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content'])) {
        $content = trim($_POST['content']);
        if (!empty($content)) {
            $stmt = $db->prepare("INSERT INTO posts (user_id, content) VALUES (?, ?)");
            if ($stmt->execute([$_SESSION['user_id'], $content])) {
                echo "<p style='color:green'>✓ Post created! <a href='test-posts-direct.php'>Refresh</a></p>";
            } else {
                echo "<p style='color:red'>Failed to create post</p>";
            }
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
?>