<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <section>
        <div>
            <div>
                <form action="function/login.php" method="post">
                    <h1>Form Login</h1>
                    <p>Masukan password dan email</p> <br />
                    <label for="">Email</label> <br />
                    <input type="email" name="email" placeholder="email" required />

                    <br /><br />
                    <label for="">Password</label> <br />
                    <input type="password" name="password" placeholder="password" required />

                    <br /><br />

                    <button name="login" type="submit">Login</button> <br />
                    belum punya akun? <a href="register.php">Daftar</a>
                </form>
            </div>
        </div>
    </section>
</body>
</html>