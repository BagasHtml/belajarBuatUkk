<?php 
include_once '../database/koneksi.php';
session_start();

$sql = "SELECT * FROM login";
$result = $conn->query($sql);

$no = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View</title>
</head>
<body>
    <a href="add.php">add user</a>
    <a href="../dashboard.php">Kembali ke dashboard</a>
    <table border="1"> 
        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Username</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead> 
        <tbody>
            <?php foreach($result as $r): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $r['email'] ?></td>
                <td><?= $r['username'] ?></td>
                <td><?= $r['role'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $r['id'] ?>">Edit</a> 
                    <a href="delete.php?id=<?= $r['id'] ?>">
                        Delete
                    </a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</body>
</html>