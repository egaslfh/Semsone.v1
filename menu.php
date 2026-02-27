<?php
session_start();

if(!isset($_SESSION["is_login"])){
    header('Location:login.php');
    exit;
}

if(isset($_POST["logout"])){
    session_unset();
    session_destroy();
    header('Location:index.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semsone - Our Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="layout/style.css">
</head>
<body class="bg-light">
    
    <?php include "layout/header.html"?>

    <header class="menu-header text-center text-white">
        <div class="container">
            <h1 class="display-4 fw-bold">OUR MENU</h1>
            <p class="lead">Perhitungan Omset Untuk Harga Jual Produk</p>
        </div>
    </header>

    <div class="container my-5">
        <div class="row g-4">
            <div class="col-md-4 col-sm-6">
                <div class="card menu-card-premium h-100 shadow-sm border-0">
                    <div class="badge-price">Rp 12.000</div>
                    <img src="menu/markisa.png" class="card-img-top p-3" alt="Markisa Sprite">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold">Markisa Sprite</h5>
                        <p class="card-text text-muted">Modal = Rp.5.500<br>Pajak 20% = Rp.2.400<br> Operasional = Rp.1.200<br>Keuntungan = Rp.2.900</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="card menu-card-premium h-100 shadow-sm border-0">
                    <div class="badge-price">Rp 3.000</div>
                    <img src="menu/cireng.jpg" class="card-img-top p-3" alt="Cireng Isi">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold">Cireng Isi</h5>
                        <p class="card-text text-muted">Modal = Rp.1.600<br>Pajak 20% = Rp.600<br> Operasional = Rp.300<br>Keuntungan = Rp.500</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="card menu-card-premium h-100 shadow-sm border-0">
                    <div class="badge-price">Rp 15.000</div>
                    <img src="menu/dimsum.jpg" class="card-img-top p-3" alt="Dimsum Siomay">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold">Dimsum Siomay</h5>
                        <p class="card-text text-muted">Modal = Rp.9.000<br>Pajak 20% = Rp.3.000<br> Operasional = Rp.1.500<br>Keuntungan = Rp.1.500</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="card menu-card-premium h-100 shadow-sm border-0">
                    <div class="badge-price">Rp 18.000</div>
                    <img src="menu/dimsum mentai.jpg" class="card-img-top p-3" alt="Dimsum Mentai">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold">Dimsum Mentai</h5>
                        <p class="card-text text-muted">Modal = Rp.1.500<br>Pajak 20% = Rp.3.600<br> Operasional = Rp.1.800<br>Keuntungan = Rp.2.100</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="card menu-card-premium h-100 shadow-sm border-0">
                    <div class="badge-price">Rp 15.000</div>
                    <img src="menu/wonton.jpg" class="card-img-top p-3" alt="Wonton">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold">Wonton Chilli Oil</h5>
                        <p class="card-text text-muted">Modal = Rp.5.500<br>Pajak 20% = Rp.3.000<br> Operasional = Rp.1.500<br>Keuntungan = Rp.5.000</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="card menu-card-premium h-100 shadow-sm border-0">
                    <div class="badge-price">Rp 12.000</div>
                    <img src="menu/guren.png" class="card-img-top p-3" alt="Kopi Gula Aren">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold">Kopi Gula Aren</h5>
                        <p class="card-text text-muted">Modal = Rp.6.500<br>Pajak 20% = Rp.2.400<br> Operasional = Rp.1.200<br>Keuntungan = Rp.1.900</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "layout/footer.html"?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>