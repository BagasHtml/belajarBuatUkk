<?php 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="../function/add.php" method="post">
        <label for="">Email</label> <br />
        <input type="email" name="email" placeholder="email" required />

        <br /><br />

        <label for="">Username</label> <br />
        <input type="text" name="username" placeholder="username" required />

        <br /><br />

        <label for="">Role</label> <br />
        <input type="text" name="role" placeholder="role" required />

        <br /><br />

        <button name="add" type="submit">Add</button>
    </form>
</body>
</html>