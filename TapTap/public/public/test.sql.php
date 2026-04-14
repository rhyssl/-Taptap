<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>SQL Test Page</h1>";

try {
    require_once '../config/bootstrap.php';
    $db = Database::getInstance()->getConnection();
    
    echo "<h2>Test 1: Simple SELECT without LIMIT</h2>";
    $stmt = $db->prepare("SELECT * FROM posts LIMIT 5");
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p>Found " . count($posts) . " posts</p>";
    
    echo "<h2>Test 2: SELECT with LIMIT and OFFSET using integers directly</h2>";
    $limit = 20;
    $offset = 0;
    $stmt = $db->prepare("SELECT * FROM posts LIMIT $limit OFFSET $offset");
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p>Found " . count($posts) . " posts</p>";
    
    echo "<h2>Test 3: SELECT with JOIN</h2>";
    $stmt = $db->prepare("
        SELECT p.*, u.username, u.full_name, u.profile_image
        FROM posts p
        LEFT JOIN users u ON p.user_id = u.id
        ORDER BY p.created_at DESC
        LIMIT 5
    ");
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p>Found " . count($posts) . " posts with user data</p>";
    
    echo "<h2>Test 4: Full query with subqueries (the one causing error)</h2>";
    $limit = 20;
    $offset = 0;
    
    $sql = "
        SELECT p.*, u.username, u.full_name, u.profile_image,
               (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count,
               (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count
        FROM posts p
        LEFT JOIN users u ON p.user_id = u.id
        ORDER BY p.created_at DESC
        LIMIT $limit OFFSET $offset
    ";
    
    echo "<p>SQL Query:</p>";
    echo "<pre>" . htmlspecialchars($sql) . "</pre>";
    
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p>Found " . count($posts) . " posts with counts</p>";
    
    if (count($posts) > 0) {
        echo "<pre>";
        print_r($posts[0]);
        echo "</pre>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
    echo "<pre>";
    echo $e->getTraceAsString();
    echo "</pre>";
}
?>