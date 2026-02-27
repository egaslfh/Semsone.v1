<?php
session_start();

if(!isset($_SESSION["is_login"])){
    header('Location:index.php');
    exit;
}

if(isset($_POST["logout"])){
    session_unset();
    session_destroy();
    header('Location:index.php');
    exit;
}
?>

<?php
session_start();
if(!isset($_SESSION["is_login"])){
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semsone - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="layout/style.css">
</head>
<body class="bg-light">

    <?php include "layout/header.html"?>

    <section class="hero-section">
        <img src="layout/bg (1).png" class="hero-img">
        <div class="hero-text">
            <h1 class="display-5 fw-bold">Halo, <?= $_SESSION["username"] ?>!</h1>
            <p class="lead">Selamat datang kembali di dashboard Semsone.</p>
        </div>
    </section>

    <div class="container my-5">
        <h2 class="section-title text-center mb-4 fw-bold">Daftar Menu Favorit</h2>
        <div class="row g-3 mb-5 justify-content-center">
            <?php
            $menus = [
                ['n' => 'Markisa Sprite', 'i' => 'menu/markisa.png'],
                ['n' => 'Cireng Isi', 'i' => 'menu/cireng.jpg'],
                ['n' => 'Dimsum Siomay', 'i' => 'menu/dimsum.jpg'],
                ['n' => 'Dimsum Mentai', 'i' => 'menu/dimsum mentai.jpg'],
                ['n' => 'Wonton', 'i' => 'menu/wonton.jpg'],
                ['n' => 'Kopi Aren', 'i' => 'menu/guren.png'],
            ];
            foreach($menus as $m): ?>
            <div class="col-6 col-md-2 text-center">
                <div class="menu-card card border-0 shadow-sm p-2 rounded-3">
                    <img src="<?= $m['i'] ?>" class="rounded-3 mb-2 menu-thumbnail">
                    <p class="small fw-bold m-0"><?= $m['n'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <h2 class="section-title text-center mb-4 fw-bold">Tim Semsone</h2>
        
        <div id="memberCarousel" class="carousel carousel-dark slide shadow-sm rounded-4 bg-white overflow-hidden" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="3000">
                    <img src="layout/dhenia.png" class="member-circle-img shadow">
                    <h4 class="fw-bold">Dhenia Putri Nuraini</h4>
                    <p class="text-muted">Ketua</p>
                </div>
                <div class="carousel-item" data-bs-interval="3000">
                    <img src="layout/ega.png" class="member-circle-img shadow">
                    <h4 class="fw-bold">Ega Silfhia</h4>
                    <p class="text-muted">Sekertaris</p>
                </div>
                <div class="carousel-item" data-bs-interval="3000">
                    <img src="layout/ijal.png" class="member-circle-img shadow">
                    <h4 class="fw-bold">Fahridzal Nur Sidiq</h4>
                    <p class="text-muted">Wakil Ketua</p>
                </div>
                <div class="carousel-item" data-bs-interval="3000">
                    <img src="layout/zul.png" class="member-circle-img shadow">
                    <h4 class="fw-bold">Zul Fikri Nugroho</h4>
                    <p class="text-muted">Finance</p>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#memberCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#memberCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <div class="about-section mt-5 p-4 bg-white rounded-4 shadow-sm row align-items-center">
            <div class="col-md-5">
                <img src="layout/us.jpg" class="img-fluid rounded-4 shadow">
            </div>
            <div class="col-md-7 ps-md-5 mt-4 mt-md-0">
                <h2 class="fw-bold mb-3">Ini Kami</h2>
                <p class="text-muted">ada dhenia, ada ijal, ada jul ada ega, ada aldi sama dapa juga</p>
            </div>
        </div>
    </div>

    <?php include "layout/footer.html"?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>