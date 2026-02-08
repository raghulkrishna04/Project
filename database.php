<?php
// includes/database.php
require_once 'config.php';

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error . 
        ". Please check your database configuration.");
}

// Set charset
$conn->set_charset("utf8mb4");

// Global database variable
$db = $conn;

// Simple query function
function db_query($sql) {
    global $db;
    return $db->query($sql);
}

// Escape string
function db_escape($string) {
    global $db;
    return $db->real_escape_string($string);
}
?>