<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$host   = "localhost";
$dbname = "escape_room_db";
$user   = "root";
$pass   = "";  // vide par défaut dans XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
    exit;
}
?>