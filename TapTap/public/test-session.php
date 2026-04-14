<?php
session_start();
echo "<h1>Session Test</h1>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<p><a href='index.php?url=auth/login'>Go to Login</a></p>";
echo "<p><a href='index.php?url=posts'>Go to Posts</a></p>";
?>