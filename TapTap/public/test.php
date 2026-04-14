<?php
echo "<h1>TapTap System Check</h1>";

// Check PHP version
echo "<p>PHP Version: " . phpversion() . "</p>";

// Check if config file exists
if (file_exists('../config/database.php')) {
    echo "<p style='color:green'>✓ config/database.php exists</p>";
} else {
    echo "<p style='color:red'>✗ config/database.php missing</p>";
}

// Check database connection
try {
    require_once '../config/database.php';
    $db = Database::getInstance()->getConnection();
    echo "<p style='color:green'>✓ Database connected</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Database error: " . $e->getMessage() . "</p>";
}

// Check upload directories
$dirs = [
    '../public/assets/uploads/profiles',
    '../public/assets/uploads/posts'
];

foreach ($dirs as $dir) {
    if (file_exists($dir)) {
        echo "<p style='color:green'>✓ $dir exists</p>";
    } else {
        echo "<p style='color:red'>✗ $dir missing</p>";
    }
}

echo "<p><a href='" . url('auth/register') . "'>Click here to register</a></p>";
?>