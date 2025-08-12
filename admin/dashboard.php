<?php
include("../config/koneksi.php");
$query = "SELECT * FROM users WHERE role ='user'";
$data = mysqli_query($conn, $query);




?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-solid-rounded/css/uicons-solid-rounded.css'>
     <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jersey+20&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-solid-rounded/css/uicons-solid-rounded.css'>
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>

</head>
<body>
    <div class="main-content">
        <div class="sidebar">
            <div class="header-sidebar">
                <h1 class="jersey-25-regular primary">kopi-kita</h1>
            </div>
            <div class="sidebar-items">
                <div class="sidebar-item active-nav">
                    <i class="fi fi-rr-dashboard "></i>
                    <a href="#">dashboard</a>
                </div>
                <div class="sidebar-item">
                    <i class="fi fi-rr-box-open-full"></i>
                    <a href="pesanan.php">pesanan</a>
                </div>
                <div class="sidebar-item">
                    <i class="fi fi-rr-boxes"></i>
                    <a href="produk.php">produk</a>
                </div>
                <div class="sidebar-item">
                    <i class="fi fi-rr-users-alt"></i>
                    <a href="user.php">user</a>
                </div>
            </div>
        </div>
        <div class="content">
            <div class="header-content">
                <h1 class="">dashboard</h1>
            </div>
            <div class="container-card">
                <div class="card">
                    <div class="card-head">
                        <i class="fi fi-rr-order-history"></i>
                        <h1>order</h1>
                    </div>
                    <a href="pesanan.php" class="card-detail">
                        <h2>20 proses</h2>
                    </a>
                </div>
                <div class="card">
                    <div class="card-head">
                        <i class="fi fi-rr-box-circle-check"></i>
                        <h1>packing</h1>
                    </div>
                    <a href="pesanan.php" class="card-detail">
                        <h2>12 barang</h2>
                    </a>
                </div>
                <div class="card">
                    <div class="card-head">
                        <i class="fi fi-rr-shipping-fast"></i>
                        <h1>distributions</h1>
                    </div>
                    <a href="pesanan.php" class="card-detail">
                        <h2>2 pesanan</h2>
                    </a>
                </div>
                <div class="card">
                    <div class="card-head">
                        <i class="fi fi-rr-hand-holding-box"></i>
                        <h1>diterima</h1>
                    </div>
                    <a href="pesanan.php" class="card-detail">
                        <h2>2 pesanan</h2>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>