<?php
include("../config/koneksi.php");
$query = "SELECT *  FROM products LEFT JOIN product_variants ON products.id = product_variants.product_id  LEFT JOIN categories ON categories.id = products.category_id";
$data = mysqli_query($conn, $query);

// foreach($data as $user){
//     echo($user['name']);
// }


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
                <div class="sidebar-item ">
                    <i class="fi fi-rr-dashboard "></i>
                    <a href="dashboard.php">dashboard</a>
                </div>
                <div class="sidebar-item ">
                    <i class="fi fi-rr-box-open-full"></i>
                    <a href="pesanan.php">pesanan</a>
                </div>
                <div class="sidebar-item active-nav">
                    <i class="fi fi-rr-boxes"></i>
                    <a href="#">produk</a>
                </div>
                <div class="sidebar-item">
                    <i class="fi fi-rr-users-alt"></i>
                    <a href="user.php">user</a>
                </div>
            </div>
        </div>
        <div class="content">
            <div class="header-content">
                <h1 class="">produk</h1>
            </div>
             <div class="container-table">
            <div class="table-content">
                    <table class="table table-hover">
                    <thead>
                        <tr>
                        <th scope="col">no</th>
                        <th scope="col">nama</th>
                        <th scope="col">asal</th>
                        <th scope="col">jenis</th>
                        <th scope="col">stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1?>
                        <?php foreach($data as $product): ?>
                        <tr>
                        <th scope="row"><?= $no?></th>
                        <td><?=$product['name']?></td>
                        <td><?=$product['origin']?></td>
                        <td><?=$product['variant']?></td>
                        <td><?=$product['stock']?></td>
                        </tr>
                        <?php $no++?>
                        <!-- <?php var_dump($product);?> -->
                        <?php endforeach?>
                    </tbody>
                    </table>
                </div>
                </div>
        </div>
    </div>
</body>
</html>