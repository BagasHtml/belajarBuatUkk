<?php 
include_once '../database/koneksi.php';
session_start();

$id = $_GET['id'];

$data = mysqli_fetch_array($conn->query("SELECT * FROM login WHERE id = '$id'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="../function/edit.php" method="post">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">

        <label for="">Email</label> <br />
        <input type="email" name="email" value="<?= $data['email'] ?>" required />

        <br /><br />

        <label for="">Username</label> <br />
        <input type="text" name="username" value="<?= $data['username'] ?>" required />

        <br /><br />

        <label for="">Role</label> <br />
        <input type="text" name="role" value="<?= $data['role'] ?>" required />

        <br /><br />

        <button name="edit" type="submit">Edit</button>
    </form>
</body>
</html>