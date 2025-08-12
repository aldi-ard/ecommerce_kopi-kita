<?php
session_start();
if(isset($_POST['logout'])) {
  session_destroy();
}


session_start();
$username = $_SESSION['username'];

if(!isset($username)){
    echo "<script>
            alert('Silahkan login untuk ke menu SHOP!');
            window.location.href = 'login.php';
        </script>";
}




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jersey+20&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>  
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<style>
        /* Variabel Warna (opsional, tapi praktik yang baik) */
        body {
            background-color: var(--dark-bg);
            font-family: 'Inter', sans-serif;
        .jersey-20-regular { font-family: "Jersey 20", sans-serif; }

        }
        
        /* === MODAL STYLING === */
        .modal-overlay {
            /* Perbaikan utama: Menggunakan position:fixed */
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1050; /* Pastikan di atas semua elemen lain */
            
            /* Sembunyikan secara default */
            display: none; 

            width: 100%;
            height: 100%;
            overflow-y: auto; /* Agar bisa di-scroll jika kontennya panjang */

            /* Efek latar belakang gelap transparan */
            background-color: rgba(0, 0, 0, 0.6); 

            /* Flexbox untuk menengahkan modal */
            justify-content: center;
            align-items: center;
        }
        
        /* Tambahkan kelas 'active' untuk menampilkan modal dengan JavaScript */
        .modal-overlay.active {
            display: flex;
        }
        .option-active{
            color:rgb(0, 0, 0) ;
            font-weight: 400;
            border: 5px solid black;
        }
        .option-btn{
          color: #555;
          font-weight: 500;
          border: 2px solid black;
        }
        .option-btn-size{
          color: #555;
          font-weight: 500;
          border: 2px solid black;
        }
        .option-btn-size.active{
          color:rgb(0, 0, 0);
          font-weight: 400;
          border: 1px solid black;
        }
        
        .product-modal {
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 850px;
            padding: 28px;
            box-sizing: border-box;
            margin: 20px; /* Jarak dari tepi layar pada mobile */
        }
        
        .modal-body {
            display: flex;
            gap: 32px;
        }


        /* --- Sisa CSS Modal (sudah benar, hanya copy-paste dari kode Anda) --- */
        .product-image-section{flex:1;min-width:0}.product-image-section img{width:100%;height:auto;aspect-ratio:1/1;object-fit:cover;border-radius:12px;background-color:#f0f0f0}.product-description{font-size:14px;color:#555;line-height:1.6;margin:20px 0}.product-price{font-size:28px;font-weight:700;color:#111;margin:0}.product-options-section{flex:1;min-width:0}.product-options-section .option-group:first-child h2{display:block;margin:0 0 24px 0;font-size:32px}.option-group{margin-bottom:24px}.option-group label{display:block;font-weight:600;font-size:14px;text-transform:capitalize;margin-bottom:12px}
        .option-buttons{display:flex;flex-wrap:wrap;gap:12px}
        .option-btn{padding:8px 20px;border:1px solid #dcdcdc;background-color:#fff;border-radius:8px;cursor:pointer;font-size:14px;font-family:'Inter',sans-serif;transition:all .2s ease}
        .option-btn-size{padding:8px 20px;border:1px solid #dcdcdc;background-color:#fff;border-radius:8px;cursor:pointer;font-size:14px;font-family:'Inter',sans-serif;transition:all .2s ease}
          
          .option-btn:hover{background-color:#f5f5f5}.option-btn.active{border-color:#333;background-color:#f0f0f0;font-weight:600}.address-input-wrapper{position:relative}.address-input-wrapper input{width:100%;padding:12px 16px;border:1px solid #dcdcdc;border-radius:8px;font-size:14px;box-sizing:border-box}.address-input-wrapper span{position:absolute;right:16px;top:50%;transform:translateY(-50%);color:#888;font-size:20px}.quantity-selector{display:flex;align-items:center;border:1px solid #dcdcdc;border-radius:8px;overflow:hidden;width:fit-content}.quantity-selector .quantity-btn{background-color:#f9f9f9;border:none;width:38px;height:38px;font-size:20px;cursor:pointer;color:#555}.quantity-selector input{width:50px;text-align:center;border:none;font-size:16px;font-weight:600;}.quantity-selector input::-webkit-outer-spin-button,.quantity-selector input::-webkit-inner-spin-button{-webkit-appearance:none;margin:0}.modal-footer{display:flex;gap:16px;margin-top:24px}.btn{flex:1;padding:14px;font-size:16px;font-weight:600;border-radius:10px;cursor:pointer;text-transform:capitalize;transition:all .2s ease}.btn-troli{background-color:#fff;border:2px solid var(--primary-color);color:var(--primary-color)}.btn-troli:hover{background-color:#fff7ed}.btn-checkout{background-color:var(--primary-color);border:2px solid var(--primary-color);color:#fff}.btn-checkout:hover{background-color:#ffff;border-color:#ea580c; color: black}
        .btn-troli:hover{
          height: 50px;
          color: #dcdcdc !important;
          background-color: #ea580c;
        }
        .btn-checkout:hover{
          height: 58px;
          color:rgb(0, 0, 0) !important;
          background-color:rgb(255, 249, 246) !important;
        }
        /* Responsive */
        @media (max-width: 768px){.modal-body{flex-direction:column}}
        .jersey-20-regular { font-family: "Jersey 20", sans-serif; }
        
        /* CSS Lainnya dari project Anda (disederhanakan) */
        /* .primary { color: var(--primary-color) !important; }
        /* .card-shop { background-color: #2b2b2b; color: #fff; }  */ 

    </style>

</head>
<body class="bg-dark" >
  <div class="content" style="position:relative; width: 100vw;">
    <nav class="nav container-fluid d-flex justify-content-between align-items-center  px-5" >
        <div class="logo d-flex align-items-center gap-3">
            <div class="logo-item"></div>
            <div class="primary jersey-20-regular fs-5">KOPI <span style="color: white;">KITA</span></div>
        </div>
        <div class="navbar d-flex gap-5">
            <a href="index.php" class="nav-items text-sm link-custom text-decoration-none primary">HOME</a>
            <a href="index.php#product" class="nav-items text-sm link-custom text-decoration-none primary">PRODUCT</a>
            <a href="index.php#about" class="nav-items text-sm link-custom text-decoration-none primary">ABOUT</a>
            <a href="index.php#footer" class="nav-items text-sm link-custom text-decoration-none primary">CONTACT</a>
            <a href="#" class="nav-items text-sm link-custom text-decoration-none primary active">SHOP -></a>
        </div>
        <div >
            <i class="primary fi fi-rr-apps" class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions"></i>
        </div>
    </nav>
 
<!-- menu sidebar -->

<div class="offcanvas offcanvas-end bg-dark" data-bs-scroll="true" style="width: 22vw !important;" tabindex="-1" id="offcanvasWithBothOptions" aria-labelledby="offcanvasWithBothOptionsLabel">
  <div class="offcanvas-header" style="border-bottom: 1px solid var(--primary); box-shadow: 5px 1px 5px black;">
    <div class="d-flex gap-3 col">
    <div class="logo-item" style="border-radius: 50%;"></div>
    <div>
    <h5 class="offcanvas-title jersey-20-regular" id="offcanvasWithBothOptionsLabel">profil</h5>
    </div>
    </div>
    <!-- <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button> -->
  </div>
    <div class="offcanvas-body">
        <div class="row gap-3">
            <a class="nav-items text-sm link-custom text-decoration-none link-sidebar"  href="user/editprofile.php">edit profil</a>
            <a class="nav-items text-sm link-custom text-decoration-none link-sidebar"  href="user/alamat.php">alamat</a>
            <a class="nav-items text-sm link-custom text-decoration-none link-sidebar"  href="user/pesanan.php">pesanan</a>
            <a class="nav-items text-sm link-custom text-decoration-none link-sidebar"  href="user/troli.php">troli</a>
        </div>
    </div>
    <form method="POST" style="width: 100%;" class="align-items-center d-flex justify-content-center mb-4">
        <input type="submit" value="logout" name="logout" class="btn btn-primary btn-custom jersey-20-regular" style="width: 80%;border: none;"/>
    </form>
</div>


<!-- end sidebar -->


<section class="product mb-4">

  <div class="container-fluid pt-5" style="width: 80vw;">
    <div class="row g-4"> <!-- g-4 = gap antar grid -->
      
      <!-- CARD START -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card card-shop pb-3 h-100">
          <div class="foto-product">
            <img src="assets/img/produk/cupandpaperbag.jpg" class="w-100 h-100 rounded" style="object-fit:cover;" alt="">
          </div>
          <div class="div-nama">
            <h1 class="jersey-20-regular" style="font-size: 1.1rem">Toraja</h1>
          </div>
          <div class="div-harga">
            <h1 class="primary jersey-20-regular" style="font-size: 1.1rem;text-decoration: underline;">Rp. 80.000,00</h1>
          </div>
          <div class="detail-product">
            <p class="poppins-medium-italic px-4" style="font-size: 10px; text-align: center;">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Vel, eveniet cupiditate! Doloribus, quaerat laboriosam! Eius aperiam nihil sequi vitae dicta voluptas praesentium n</p>
          </div>
            <div class="cta-shop mx-auto">
            <button class="btn-shop jersey-20-regular" onclick="openModal()" style="font-size: 1.1rem;">keranjang</button>
            <button class="btn-troli" onclick="openModal()"><i class="fi fi-rr-shopping-cart"></i></button>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card card-shop pb-3 h-100">
          <div class="foto-product">
            <img src="assets/img/produk/cupandpaperbag.jpg" class="w-100 h-100 rounded" style="object-fit:cover;" alt="">
          </div>
          <div class="div-nama">
            <h1 class="jersey-20-regular" style="font-size: 1.1rem">Toraja</h1>
          </div>
          <div class="div-harga">
            <h1 class="primary jersey-20-regular" style="font-size: 1.1rem;text-decoration: underline;">Rp. 80.000,00</h1>
          </div>
          <div class="detail-product">
            <p class="poppins-medium-italic px-4" style="font-size: 10px; text-align: center;">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Vel, eveniet cupiditate! Doloribus, quaerat laboriosam! Eius aperiam nihil sequi vitae dicta voluptas praesentium n</p>
          </div>
            <div class="cta-shop mx-auto">
            <button class="btn-shop jersey-20-regular" onclick="openModal()" style="font-size: 1.1rem;">keranjang</button>
            <button class="btn-troli" onclick="openModal()"><i class="fi fi-rr-shopping-cart"></i></button>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card card-shop pb-3 h-100">
          <div class="foto-product">
            <img src="assets/img/produk/cupandpaperbag.jpg" class="w-100 h-100 rounded" style="object-fit:cover;" alt="">
          </div>
          <div class="div-nama">
            <h1 class="jersey-20-regular" style="font-size: 1.1rem">Toraja</h1>
          </div>
          <div class="div-harga">
            <h1 class="primary jersey-20-regular" style="font-size: 1.1rem;text-decoration: underline;">Rp. 80.000,00</h1>
          </div>
          <div class="detail-product">
            <p class="poppins-medium-italic px-4" style="font-size: 10px; text-align: center;">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Vel, eveniet cupiditate! Doloribus, quaerat laboriosam! Eius aperiam nihil sequi vitae dicta voluptas praesentium n</p>
          </div>
          <div class="cta-shop mx-auto">
            <button class="btn-shop jersey-20-regular" onclick="openModal()" style="font-size: 1.1rem;">keranjang</button>
            <button class="btn-troli" onclick="openModal()"><i class="fi fi-rr-shopping-cart"></i></button>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card card-shop pb-3 h-100">
          <div class="foto-product">
            <img src="assets/img/produk/cupandpaperbag.jpg" class="w-100 h-100 rounded" style="object-fit:cover;" alt="">
          </div>
          <div class="div-nama">
            <h1 class="jersey-20-regular" style="font-size: 1.1rem">Toraja</h1>
          </div>
          <div class="div-harga">
            <h1 class="primary jersey-20-regular" style="font-size: 1.1rem;text-decoration: underline;">Rp. 80.000,00</h1>
          </div>
          <div class="detail-product">
            <p class="poppins-medium-italic px-4" style="font-size: 10px; text-align: center;">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Vel, eveniet cupiditate! Doloribus, quaerat laboriosam! Eius aperiam nihil sequi vitae dicta voluptas praesentium n</p>
          </div>
          <div class="cta-shop mx-auto">
            <button class="btn-shop jersey-20-regular" onclick="openModal()" style="font-size: 1.1rem;">keranjang</button>
            <button class="btn-troli" onclick="openModal()"><i class="fi fi-rr-shopping-cart"></i></button>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-md-3">
        <div class="card card-shop pb-3 h-100">
          <div class="foto-product">
            <img src="assets/img/produk/cupandpaperbag.jpg" class="w-100 h-100 rounded" style="object-fit:cover;" alt="">
          </div>
          <div class="div-nama">
            <h1 class="jersey-20-regular" style="font-size: 1.1rem">Toraja</h1>
          </div>
          <div class="div-harga">
            <h1 class="primary jersey-20-regular" style="font-size: 1.1rem;text-decoration: underline;">Rp. 80.000,00</h1>
          </div>
          <div class="detail-product">
            <p class="poppins-medium-italic px-4" style="font-size: 10px; text-align: center;">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Vel, eveniet cupiditate! Doloribus, quaerat laboriosam! Eius aperiam nihil sequi vitae dicta voluptas praesentium n</p>
          </div>
            <div class="cta-shop mx-auto">
            <button class="btn-shop jersey-20-regular" onclick="openModal()" style="font-size: 1.1rem;">keranjang</button>
            <button class="btn-troli" onclick="openModal()"><i class="fi fi-rr-shopping-cart"></i></button>
          </div>
        </div>
      </div>
      <!-- CARD END -->
       <!-- Card Produk -->
 <div class="modal-overlay" id="product-modal-overlay">
        <div class="product-modal">
            <form class="modal-body" method="POST">
                <div class="product-image-section">
                    <img src="assets/img/produk/cupandpaperbag.jpg" alt="Kopi Toraja dalam kemasan dan cangkir">
                    <p class="product-description">
                        Memiliki rasa earthy yang khas, dengan sentuhan rempah dan herbal. Ditanam di pegunungan Toraja, kopi Arabika ini punya karakter bold, low acidity, dan aroma eksotis yang sulit dilupakan.
                    </p>
                    <p class="product-price">Rp. 35.000</p>
                </div>
                <div class="product-options-section">
                    <div class="option-group">
                        <h2 style="color:rgb(0, 0, 0);" class="primary jersey-20-regular">Kopi Toraja</h2>
                    </div>
                    <div class="option-group">
                      <label for="variant" style="color:rgb(85, 85, 85);">Variant</label>
                      
                      <!-- Tombol varian -->
                      <div id="variantOptions" class="option-buttons">
                        <div class="option-btn" data-value="Giling">Giling</div>
                        <div class="option-btn" data-value="Biji Murni">Biji Murni</div>
                        <div class="option-btn" data-value="Bubuk">Bubuk</div>
                      </div>
                       <!-- Input hidden untuk dikirim ke PHP -->
                      <input type="hidden" name="variant" id="variantInput">  
              
                    <div class="option-group" >
                      <label for="variant" style="color:rgb(85, 85, 85); " class="mt-4">Size</label>
                      
                      <!-- Tombol varian -->
                      <div id="sizeOptions" class="option-buttons">
                        <div class="option-btn-size" data-value="300ml">300ml</div>
                        <div class="option-btn-size" data-value="150ml">150ml</div>
                      </div>
                       <!-- Input hidden untuk dikirim ke PHP -->
                      <input type="hidden" name="size" id="sizeInput"> 
                 
                     <div class="option-group">
                      <label for="qty" style="color:rgb(87, 87, 87);">Qty</label>
                      <div class="quantity-selector">
                        <button type="button" class="quantity-btn"  id="decrease">-</button>
                        <input type="number" name="qty" id="qty" value="1" min="1">
                        <button type="button" class="quantity-btn" id="increase">+</button>
                      </div>
                    </div>
                </div>
            </form>
            <div class="modal-footer">
                <button class="btn btn-troli" style="color: black; border:2px solid rgb(173, 173, 173)" onclick="closeModal()">troli</button>
                <button class="btn btn-checkout"  style="color: white; background-color:#ea580c; border:2px solid #ea580c" onclick="closeModal()">checkout</button>
            </div>
        </div>
      </div>
      
</body>
</html>

    </div>
  </div>
</section>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

 <script>
        // Ambil elemen modal overlay
        const modalOverlay = document.getElementById('product-modal-overlay');

        function openModal() {
            // Tampilkan modal dengan menambahkan kelas 'active'
            modalOverlay.classList.add('active');
        }

        function closeModal() {
            // Sembunyikan modal dengan menghapus kelas 'active'
            modalOverlay.classList.remove('active');
        }

        // Opsional: Tutup modal jika user mengklik area gelap di luar modal
        modalOverlay.addEventListener('click', function(event) {
            // Cek jika yang diklik adalah area overlay itu sendiri, bukan konten modal di dalamnya
            if (event.target === modalOverlay) {
                closeModal();
            }
        });
        const buttons = document.querySelectorAll('.option-btn');
        const variantInput = document.getElementById('variantInput');

        buttons.forEach(btn => {
          btn.addEventListener('click', () => {
            // Reset semua tombol
            buttons.forEach(b => b.classList.remove('active'));

            // Aktifkan yang diklik
            btn.classList.add('active');

            // Simpan value ke hidden input
            variantInput.value = btn.dataset.value;
          });
        });
        const buttonsSize = document.querySelectorAll('.option-btn-size');
        const variantSize = document.getElementById('sizeOption');

        buttonsSize.forEach(btn => {
          btn.addEventListener('click', () => {
            // Reset semua tombol
            buttonsSize.forEach(b => b.classList.remove('active'));

            // Aktifkan yang diklik
            btn.classList.add('active');

            // Simpan value ke hidden input
            variantSize.value = btn.dataset.value;
          });
        });


          const qtyInput = document.getElementById("qty");
          const btnPlus = document.getElementById("increase");
          const btnMinus = document.getElementById("decrease");

          btnPlus.addEventListener("click", () => {
            qtyInput.value = parseInt(qtyInput.value) + 1;
          });

          btnMinus.addEventListener("click", () => {
            if (qtyInput.value > 1) {
              qtyInput.value = parseInt(qtyInput.value) - 1;
            }
          });
    </script>
</body>
</html>