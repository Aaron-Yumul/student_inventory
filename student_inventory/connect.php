<?php
$host     = "localhost";
$user     = "root";
$password = "";
$database = "student_inventory";

$conn = new mysqli($host, $user, $password, $database);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    // Don't expose error details in production; log them instead
    error_log("DB connection failed: " . $conn->connect_error);
    die(json_encode(["error" => "Database connection failed."]));
}
?>