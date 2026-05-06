<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News Edu - Hoax Awareness</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .nav-blue { background-color: #007bff; color: white; }
        .btn-reg { background-color: #007bff; color: white; border: none; }
        .btn-login { background-color: #000; color: white; border: none; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">NEWS<span class="text-primary">EDU</span></a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="?cat=News">News</a></li>
                <li class="nav-item"><a class="nav-link" href="?cat=LifeHealth">LifeHealth</a></li>
                <li class="nav-item"><a class="nav-link" href="?cat=Automotive">Automotive</a></li>
            </ul>
            <div class="d-flex">
                <a href="register.php" class="btn btn-reg me-2">Register</a>
                <a href="login.php?redirect=dashboard.php" class="btn btn-login">Login</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4 text-center">Trending Topics</h2>
    <div class="row">
        <?php
        $cat = isset($_GET['cat']) ? $_GET['cat'] : 'News';
        $query = mysqli_query($conn, "SELECT * FROM news WHERE category='$cat'");
        while($row = mysqli_fetch_assoc($query)): ?>
        <div class="col-md-4 mb-3">
            <div class="card h-100 shadow-sm border-0">
                <img src="<?= $row['image_url'] ?>" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title"><?= $row['title'] ?></h5>
                    <p class="card-text text-muted"><?= substr($row['content'], 0, 80) ?>...</p>
                    <a href="login.php?redirect=dashboard.php" class="btn btn-outline-primary btn-sm">Baca Selengkapnya (+5 Koin)</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<script src="assets/script.js"></script>
</body>
</html>