<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

include_once "../config/database.php";

$database = new Database();
$db = $database->getConnection();

// Query data dari tabel users
$query = "SELECT * FROM users";
$stmt = $db->prepare($query);
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tampilkan hasil dalam JSON
echo json_encode($users);
?>
