<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔌 DATABASE CONNECTION TEST</h1>";

// ✅ TEST 1: AAPKA DIRECT CONNECTION
echo "<h3>Test 1: Aapka Connection Code</h3>";
$conn = mysqli_connect("127.0.0.1", "root", "", "kider_preschool", 3307);

if(!$conn){
    echo "❌ Failed: " . mysqli_connect_error() . "<br>";
} else {
    echo "✅ Success! Database Connected!<br>";
    echo "Host: 127.0.0.1:3307<br>";
    echo "Database: kider_preschool<br>";
    mysqli_close($conn);
}

echo "<hr>";

// ✅ TEST 2: CONFIG FILE
echo "<h3>Test 2: Config File</h3>";
if (file_exists('includes/config.php')) {
    require_once 'includes/config.php';
    echo "✅ Config file loaded<br>";
    echo "DB_HOST: " . DB_HOST . "<br>";
    echo "DB_PORT: " . DB_PORT . "<br>";
    echo "DB_USER: " . DB_USER . "<br>";
    echo "DB_PASS: " . (DB_PASS === '' ? 'BLANK'