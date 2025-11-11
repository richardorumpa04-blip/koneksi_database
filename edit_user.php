<?php
include_once "config/database.php";
$database = new Database();
$db = $database->getConnection();

// Ambil ID dari parameter URL
if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}
$id = $_GET['id'];

// Ambil data user berdasarkan ID
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "User tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            padding: 40px;
        }
        form {
            background: #fff;
            padding: 20px;
            width: 400px;
            border: 1px solid #ddd;
        }
        input[type=text], input[type=email] {
            width: 95%;
            padding: 8px;
            margin: 8px 0;
        }
        input[type=submit] {
            background: #007bff;
            color: #fff;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
        }
        a {
            display: inline-block;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h2>✏️ Edit Data User</h2>
    <form action="actions/update_user.php" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">
        <label>Nama:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required><br>
        <label>Email:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br>
        <input type="submit" value="Update User">
    </form>
    <a href="index.php">⬅️ Kembali ke Daftar</a>
</body>
</html>
