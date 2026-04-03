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
                <form action="function/register.php" method="post">
                    <h1>Form Register</h1>
                    <p>Selamat datang silahkan daftarkan akun anda</p> <br />
                    <label for="">Username</label> <br />
                    <input type="text" name="username" placeholder="username" required />

                    <br /><br />

                    <label for="">Email</label> <br />
                    <input type="email" name="email" placeholder="email" required />

                    <br /><br />
                    <label for="">Password</label> <br />
                    <input type="password" name="password" placeholder="password" required />

                    <br /><br />

                    <button name="login" type="submit">Login</button>
                </form>
            </div>
        </div>
    </section>
</body>
</html>