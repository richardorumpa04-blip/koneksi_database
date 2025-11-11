<?php
include_once "config/database.php";
$database = new Database();
$db = $database->getConnection();

// ============================
// Hapus Data
// ============================
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
}

// ============================
// Tambah Data
// ============================
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $stmt = $db->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    $stmt->execute([$name, $email]);
    header("Location: index.php");
    exit;
}

// ============================
// Edit Data
// ============================
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $stmt = $db->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
    $stmt->execute([$name, $email, $id]);
    header("Location: index.php");
    exit;
}

// ============================
// Ambil Data untuk Diedit
// ============================
$editUser = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}

// ============================
// Tampilkan Semua Data
// ============================
$stmt = $db->prepare("SELECT * FROM users ORDER BY id DESC");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Users (PDO CRUD)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            padding: 40px;
        }
        h2 { color: #333; }
        table {
            width: 80%;
            border-collapse: collapse;
            background: #fff;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
            text-align: left;
            padding: 10px;
        }
        th {
            background: #007bff;
            color: white;
        }
        tr:hover { background-color: #f1f1f1; }
        form {
            margin-top: 20px;
            background: #fff;
            padding: 15px;
            width: 80%;
            border: 1px solid #ddd;
        }
        input[type=text], input[type=email] {
            padding: 8px;
            width: 250px;
            margin-right: 10px;
        }
        input[type=submit] {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 15px;
            cursor: pointer;
        }
        a.btn-delete, a.btn-edit {
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
        }
        a.btn-delete { background: #dc3545; }
        a.btn-edit { background: #28a745; }
    </style>
</head>
<body>
    <h2>📋 Data Users</h2>

    <!-- Form Tambah atau Edit -->
    <form method="POST">
        <?php if ($editUser): ?>
            <input type="hidden" name="id" value="<?= htmlspecialchars($editUser['id']) ?>">
            <input type="text" name="name" value="<?= htmlspecialchars($editUser['name']) ?>" required>
            <input type="email" name="email" value="<?= htmlspecialchars($editUser['email']) ?>" required>
            <input type="submit" name="update" value="Update User">
            <a href="index.php" style="margin-left:10px;color:#007bff;">Batal</a>
        <?php else: ?>
            <input type="text" name="name" placeholder="Nama" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="submit" name="add" value="Tambah User">
        <?php endif; ?>
    </form>

    <!-- Tabel Data -->
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= htmlspecialchars($user['id']) ?></td>
            <td><?= htmlspecialchars($user['name']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td>
                <a href="?edit=<?= $user['id'] ?>" class="btn-edit">Edit</a>
                <a href="?delete=<?= $user['id'] ?>" class="btn-delete" onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
