<?php

$servername = "localhost";
$username   = "postgres";
$password   = "123";
$port       = "5432";
$dbname     = "login";

try {
    $conn = new PDO("pgsql:host=$servername;port=$port;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Log error server-side only — never expose details to the user
    error_log("DB connection failed: " . $e->getMessage());
    die("A database error occurred. Please try again later.");
}