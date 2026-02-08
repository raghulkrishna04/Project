<?php
// debug.php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

echo "<h1>Debug Information</h1>";

echo "<h2>Session Data:</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h2>GET Parameters:</h2>";
echo "<pre>";
print_r($_GET);
echo "</pre>";

echo "<h2>Current User Status:</h2>";
echo "isLoggedIn(): " . (isLoggedIn() ? 'YES' : 'NO') . "<br>";
echo "User ID: " . ($_SESSION['user_id'] ?? 'NOT SET') . "<br>";
echo "User Name: " . ($_SESSION['user_name'] ?? 'NOT SET') . "<br>";

echo "<h2>Test Links:</h2>";
echo '<a href="index.php?page=profile">Go to Profile</a><br>';
echo '<a href="index.php?page=book">Go to Book Lorry</a><br>';
echo '<a href="index.php?page=dashboard">Go to Dashboard</a>';

// Test the functions
echo "<h2>Function Tests:</h2>";
echo "getUserName(): " . getUserName() . "<br>";
echo "getUserEmail(): " . getUserEmail() . "<br>";
echo "getUserType(): " . getUserType() . "<br>";

// Check if profile.php exists
echo "<h2>File Existence:</h2>";
$pages_dir = dirname(__FILE__) . '/pages/';
echo "pages/profile.php exists: " . (file_exists($pages_dir . 'profile.php') ? 'YES' : 'NO') . "<br>";
echo "pages/book.php exists: " . (file_exists($pages_dir . 'book.php') ? 'YES' : 'NO') . "<br>";

// List all pages
echo "<h2>Available Pages:</h2>";
$pages = glob($pages_dir . '*.php');
foreach ($pages as $page) {
    echo basename($page) . "<br>";
}
?>