<?php
$host = "localhost";
$dbname = "login";
$username = "postgres"; // Default Postgres user is usually 'postgres'
$password = "123"; // Replace with your actual password
$port = "5432"; // Default PostgreSQL port is 5432

try {
    // Note the change to 'pgsql:'
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $username, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Optional: Keep this for debugging, but remove for production
    // echo "Connected to PostgreSQL successfully!";

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>