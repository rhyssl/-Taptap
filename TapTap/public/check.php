<?php
echo "<h1>System Check</h1>";
echo "<h3>PHP Version: " . phpversion() . "</h3>";

// Check if mod_rewrite is enabled
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "<p style='color:green'>✓ mod_rewrite is enabled</p>";
    } else {
        echo "<p style='color:red'>✗ mod_rewrite is NOT enabled</p>";
    }
}

// Check if config file exists
if (file_exists('../config/database.php')) {
    echo "<p style='color:green'>✓ config/database.php exists</p>";
} else {
    echo "<p style='color:red'>✗ config/database.php not found</p>";
}

// Check database connection
try {
    require_once '../config/database.php';
    $db = Database::getInstance()->getConnection();
    echo "<p style='color:green'>✓ Database connection successful</p>";
    
    // Check if tables exist
    $stmt = $db->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<p>Tables found: " . implode(', ', $tables) . "</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Database connection failed: " . $e->getMessage() . "</p>";
}

echo "<h3>Current URL: " . $_SERVER['REQUEST_URI'] . "</h3>";
?>