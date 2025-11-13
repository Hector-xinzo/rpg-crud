<?php
$host = "localhost";
$dbname = "rpg_crud";
$username = "root"; // or your hosting username
$password = "";     // your MySQL password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error connecting to DB: " . $e->getMessage());
}
?>