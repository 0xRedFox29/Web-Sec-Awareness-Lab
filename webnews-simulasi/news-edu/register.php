<?php
include 'config.php';
$message = "";

if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password']; // Dalam realitas, gunakan password_hash()

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "<div class='alert alert-danger'>Email sudah terdaftar!</div>";
    } else {
        $query = "INSERT INTO users (fullname, email, phone, password, coins) 
                  VALUES ('$fullname', '$email', '$phone', '$password', 100)";
        if (mysqli_query($conn, $query)) {
            $message = "<div class='alert alert-success'>Registrasi Berhasil! Silakan <a href='login.php'>Login</a></div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Join News Edu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { background-color: #f8f9fa; }
        .btn-blue { background-color: #007bff; color: white; border: none; }
        .btn-blue:hover { background-color: #0056b3; color: white; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="card mx-auto shadow" style="max-width: 500px; border-radius: 15px;">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">Buat Akun Baru</h3>
            <?= $message ?>
            <form method="POST">
                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="fullname" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Alamat Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button name="register" class="btn btn-blue w-100 py-2 fw-bold">Daftar Sekarang</button>
                <p class="text-center mt-3">Sudah punya akun? <a href="login.php">Login di sini</a></p>
            </form>
        </div>
    </div>
</div>
<script src="assets/script.js"></script>
</body>
</html>