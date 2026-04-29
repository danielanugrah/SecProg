<?php
session_start();

// CSRF token generator
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <link rel="stylesheet" type="text/css" href="assets/css/register.css">
</head>
<body>

<div class="box">
    <div class="right"></div>
    <div class="left">
        <div class="formbox">

            <!-- FIXED ACTION PATH -->
            <form action="/proses-register.php" method="post">

                <!-- CSRF TOKEN (ADDED) -->
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

                <label>Nama</label>
                <input type="text" name="nama" placeholder="Name" required>

                <label>Username</label>
                <input type="text" name="username" placeholder="Username" required>

                <label>E-mail</label>
                <input type="email" name="email" placeholder="E-mail" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Password" required>

                <label>Alamat</label>
                <textarea name="alamat" placeholder="Alamat" required></textarea>

                <input type="submit" name="daftar" value="Create">
            </form>

        </div>
    </div>
</div>

</body>
</html>