<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "databarang_db";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    // Database created successfully or already exists
} else {
    echo "Error creating database: " . $conn->error;
}

// Select database
$conn->select_db($dbname);

// Create table if not exists
$table_sql = "CREATE TABLE IF NOT EXISTS databarang (
    id_barang INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) NOT NULL,
    nama_barang VARCHAR(100) NOT NULL
)";

if ($conn->query($table_sql) === TRUE) {
    // Table created successfully or already exists
} else {
    echo "Error creating table: " . $conn->error;
}

// Create users table if not exists
$users_sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";

if ($conn->query($users_sql) === TRUE) {
    // Insert or update default user
    $default_pass = password_hash('12345678910', PASSWORD_DEFAULT);
    $insert_user = "INSERT INTO users (username, password) VALUES ('saya', '$default_pass') ON DUPLICATE KEY UPDATE password = VALUES(password)";
    $conn->query($insert_user);
} else {
    echo "Error creating users table: " . $conn->error;
}

// Start session
session_start();
?>
