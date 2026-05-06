<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// Logika klaim koin saat baca berita (Simulasi)
if (isset($_GET['read_id'])) {
    mysqli_query($conn, "UPDATE users SET coins = coins + 5 WHERE id = '$user_id'");
    header("Location: dashboard.php?status=success");
    exit;
}

// Ambil data terbaru user
$res = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - News Edu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">NEWS<span class="text-primary">EDU</span></a>
        
        <div class="ms-auto d-flex align-items-center">
            <div class="me-3 d-none d-md-block">
                <span class="badge bg-warning text-dark p-2">
                    <i class="bi bi-coin"></i> <?= $user['coins'] ?> Koin
                </span>
            </div>
            
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                        <?= strtoupper(substr($user['fullname'], 0, 1)) ?>
                    </div>
                    <span class="d-none d-sm-inline"><?= explode(' ', $user['fullname'])[0] ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="dropdownUser">
                    <li class="p-3">
                        <div class="small text-muted">Data Akun:</div>
                        <div class="fw-bold"><?= $user['fullname'] ?></div>
                        <div class="small"><?= $user['email'] ?></div>
                        <div class="small"><?= $user['phone'] ?></div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person"></i> Profil & Transfer</a></li>
                    <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <?php if(isset($_GET['status'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            Selamat! Anda mendapatkan <strong>5 Koin</strong> karena telah membaca berita edukasi.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col-12">
            <h3>Berita Terkini Untuk Anda</h3>
            <p class="text-muted">Baca berita di bawah ini untuk mengumpulkan koin yang bisa dicairkan!</p>
        </div>
    </div>

    <div class="row">
        <?php
        $news_query = mysqli_query($conn, "SELECT * FROM news LIMIT 6");
        while($row = mysqli_fetch_assoc($news_query)): 
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="<?= $row['image_url'] ?>" class="card-img-top" alt="news">
                <div class="card-body">
                    <span class="badge bg-info mb-2"><?= $row['category'] ?></span>
                    <h5 class="card-title"><?= $row['title'] ?></h5>
                    <p class="card-text text-muted"><?= substr($row['content'], 0, 100) ?>...</p>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="?read_id=<?= $row['id'] ?>" class="btn btn-outline-dark w-100">
                        Baca & Klaim 5 Koin
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/script.js"></script>
</body>
</html>