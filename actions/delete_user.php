<?php
include_once "../config/database.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $database = new Database();
    $db = $database->getConnection();

    $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: ../index.php");
    exit;
} else {
    echo "ID tidak ditemukan.";
}
?>
