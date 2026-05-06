<?php
include 'config.php';
session_start();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
    if (mysqli_num_rows($res) > 0) {
        $user = mysqli_fetch_assoc($res);
        $_SESSION['user'] = $user;
        
        // Simulasi Payload JWT
        $token = generateJWT(['email' => $user['email'], 'password' => $user['password']]);
        
        // CELAH OPEN REDIRECT: Mengambil 'redirect' langsung dari URL tanpa filter
        $target = isset($_GET['redirect']) ? $_GET['redirect'] : 'dashboard.php';
        header("Location: " . $target . "?token=" . $token);
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - News Edu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 400px;">
        <div class="card-body">
            <h3 class="text-center">Login</h3>
            <form method="POST">
                <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <button name="login" class="btn btn-dark w-100 text-white">Login</button>
                <p class="text-center mt-3">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
            </form>
        </div>
    </div>
</div>
<script src="assets/script.js"></script>
</body>
</html>