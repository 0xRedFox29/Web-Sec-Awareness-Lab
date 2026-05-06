<?php
include 'config.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// Refresh data koin dari DB
$res = mysqli_query($conn, "SELECT coins FROM users WHERE id='$user_id'");
$data_db = mysqli_fetch_assoc($res);
$current_coins = $data_db['coins'];

$msg = "";

if (isset($_POST['transfer'])) {
    $target_email = $_POST['target_email'];
    $amount = (int)$_POST['amount'];

    if ($amount > $current_coins) {
        $msg = "<div class='alert alert-danger'>Koin tidak cukup!</div>";
    } else {
        // Cari penerima
        $find = mysqli_query($conn, "SELECT id FROM users WHERE email='$target_email'");
        if (mysqli_num_rows($find) > 0) {
            $receiver = mysqli_fetch_assoc($find);
            $receiver_id = $receiver['id'];

            // Proses Transfer (Sederhana)
            mysqli_query($conn, "UPDATE users SET coins = coins - $amount WHERE id = '$user_id'");
            mysqli_query($conn, "UPDATE users SET coins = coins + $amount WHERE id = '$receiver_id'");
            
            $msg = "<div class='alert alert-success'>Transfer $amount koin ke $target_email Berhasil!</div>";
            $current_coins -= $amount; // Update tampilan local
        } else {
            $msg = "<div class='alert alert-warning'>Email tujuan tidak ditemukan!</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profil Saya - News Edu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Dashboard</a>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center p-4">
                <div class="bg-primary text-white rounded-circle mx-auto mb-3" style="width: 80px; height: 80px; line-height: 80px; font-size: 2rem;">
                    <?= strtoupper(substr($user['fullname'], 0, 1)) ?>
                </div>
                <h4><?= $user['fullname'] ?></h4>
                <p class="text-muted"><?= $user['email'] ?></p>
                <hr>
                <h2 class="text-success fw-bold"><?= $current_coins ?> <small class="text-muted" style="font-size: 1rem;">Koin</small></h2>
                <p class="small text-muted">100 Koin = Rp 10.000</p>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Transfer Koin ke Teman</h5>
                    <p class="text-muted small italic">Hati-hati! Jangan pernah mentransfer koin ke orang yang tidak dikenal atau melalui link yang mencurigakan.</p>
                    <?= $msg ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Email Penerima</label>
                            <input type="email" name="target_email" class="form-control" placeholder="contoh: kawan@gmail.com" required>
                        </div>
                        <div class="mb-3">
                            <label>Jumlah Koin</label>
                            <input type="number" name="amount" class="form-control" min="1" required>
                        </div>
                        <button name="transfer" class="btn btn-primary">Kirim Koin</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="assets/script.js"></script>
</body>
</html>