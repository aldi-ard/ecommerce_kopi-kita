<?php
    include("config/koneksi.php");
    session_start();



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kopi kita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jersey+20&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>  
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .box-user{
            width: 120px;
            height:35px;
            border-radius:.2rem;
            text-align : center;
            color: white;
            display: flex;
            justify-content:center;
            align-items:center;
            background-color: var(--primary);
            h1{
                font-size:.8rem;
            }
        }
    </style>
</head>
<body>
    <nav class="nav container-fluid d-flex justify-content-between align-items-center px-5" >
        <div class="logo d-flex align-items-center gap-3">
            <div class="logo-item"></div>
            <div class="primary jersey-20-regular fs-5">KOPI <span style="color: white;">KITA</span></div>
        </div>
        <div class="navbar d-flex gap-5">
            <a href="#home" class="nav-items text-sm link-custom text-decoration-none primary">HOME</a>
            <a href="#product" class="nav-items text-sm link-custom text-decoration-none primary">PRODUCT</a>
            <a href="#about" class="nav-items text-sm link-custom text-decoration-none primary">ABOUT</a>
            <a href="#footer" class="nav-items text-sm link-custom text-decoration-none primary">CONTACT</a>
            <a href="shop.php" class="nav-items text-sm link-custom text-decoration-none primary">SHOP -></a>
        </div>
        <?php if (isset($_SESSION['isLogin']) && $_SESSION['isLogin'] === true) { ?>
            <div class="box-user">
                <h1 class="">hello <?php echo($_SESSION['username'])?></h1>
            </div>
        <?php }else{ ?>
            <a href="login.php">
            <button class="btn btn-primary btn-custom jersey-20-regular">login</button>
            </a>
        <?php }?>
    </nav>
    <section id="home" class="container-fluid section-one d-flex align-items-center">
        <div class="text-head">
            <p class="jersey-25-regular" style="font-size: 48px;">
                <span class="primary" style="font-size: 64px;">Ngopi</span> bukan cuma soal rasa, ini soal <span class="primary"  style="font-size: 64px;">energi</span>
            </p>
            <p class="deskripsi">
                <span class="primary bold">Kopi kita,</span> merupakan umkm yang bergerak di bidang per-<span class="primary bold ">kopi</span>-an
                Mulai dari Kopi Hitam, Kopi Susu, sampai varian spesial lainnya — 
                semua kami racik dengan <span class="primary bold">hati</span>, 
                biar lo bisa <span class="primary bold">Copy That Energy</span> kapan aja, di mana aja.
            </p>
        </div>
    </section>
    <section id="product" class="section-product bg-dark pb-5 pt-3 ">
        <div class="header-section container-fluid d-flex justify-content-center">
            <h1 class="jersey-25-regular primary mt-5">PRODUCT</h1>
        </div>        
        <div class="deskripsi-product container-fluid d-flex justify-content-center p-3 ">
            <p class="text-center poppins-regular-italic fs-8" style="color: white;">"Jelajahi Rasa, Langkahkan Lidah ke Setiap Sudut Nusantara." Dari dataran tinggi Gayo hingga perbukitan Flores, kami menyajikan beragam kopi asli Indonesia dengan karakter unik masing-masing. Temukan favoritmu dan nikmati petualangan rasa dalam setiap seduhan.</p>
        </div>
        <div class="container-product mt-4 ">
            <div class="container header-list"><h1 class="header-list jersey-25-regular">> Category</h1></div>
            <div class="container m-auto gap-2 list-product row">
                <div class="col mx-auto card-product">
                    <div class="img d-flex justify-content-center carousel slide mt-4 bg-dark"  id="carouselExampleSlidesOnly "  data-bs-ride="carousel">
                        <!-- <img style="border-radius:1rem;width: 90%;height:181px;" src="assets/img/produk/toraja.jpg" alt=""> -->
                            <div class=" carousel-inner">
                                <div class="carousel-item active " style="width: 100%;">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">
                                        <img src="assets/img/produk/aceh.jpg" style="border-radius:1rem;width: 90%;height:181px; "  alt="...">
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">
                                        <img src="assets/img/map/map-indonesia-aceh.png"style="border-radius:1rem;width: 90%;height:181px;"  alt="...">
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">                            
                                        <img src="assets/img/produk/cup.jpg"style="border-radius:1rem;width: 90%;height:181px;"  alt="...">
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="category-name text-center mt-3 bold" style="color: white;">Toraja - Sulawesi Selatan</div>
                    <div class="category-detail d-flex justify-content-center">
                        <p class="text-center poppins-light mt-3" style="font-size: 12px; width: 235px; color: white;">
                            Memiliki rasa earthy yang khas, dengan sentuhan rempah dan herbal.Ditanam di pegunungan Toraja, kopi Arabika ini punya karakter bold, low acidity, dan aroma eksotis yang sulit dilupakan.
                        </p>
                    </div>
                    <div class="container align-items-center d-flex justify-content-center mt-2">
                        <a href="shop.php" class="btn btn-primary d-flex justify-content-center text-align-center col align-items-center">
                            <i class="fi fi-rr-shopping-cart" style="font-style: normal;text-align:center"> keranjang</i>
                        </a>
                    </div>
                </div>
                <div class="col card-product">
                   <div class="img d-flex justify-content-center carousel slide mt-4 bg-dark"  id="carouselExampleSlidesOnly "  data-bs-ride="carousel">
                        <!-- <img style="border-radius:1rem;width: 90%;height:181px;" src="assets/img/produk/toraja.jpg" alt=""> -->
                            <div class=" carousel-inner">
                                <div class="carousel-item active " style="width: 100%;">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">
                                        <img src="assets/img/produk/bali.webp" style="border-radius:1rem;width: 90%;height:181px; "  alt="...">
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">
                                        <img src="assets/img/map/map-indonesia-kitamanibali.png"style="border-radius:1rem;width: 90%;height:181px;"  alt="...">
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">                            
                                        <img src="assets/img/produk/box-240ml.webp"style="border-radius:1rem;width: 90%;height:181px;"  alt="...">
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="category-name text-center mt-3 bold" style="color: white;">Bali</div>
                    <div class="category-detail d-flex justify-content-center">
                        <p class="text-center poppins-light mt-3" style="font-size: 12px; width: 235px; color: white;">
                            Memiliki rasa earthy yang khas, dengan sentuhan rempah dan herbal.Ditanam di pegunungan Toraja, kopi Arabika ini punya karakter bold, low acidity, dan aroma eksotis yang sulit dilupakan.
                        </p>
                    </div>
                                 <div class="container align-items-center d-flex justify-content-center mt-2">
                        <div class="btn btn-primary d-flex justify-content-center text-align-center col align-items-center">
                            <i class="fi fi-rr-shopping-cart" style="font-style: normal;text-align:center"> keranjang</i>
                        </div>
                    </div>
                </div>
                <div class="col card-product">
                     <div class="img d-flex justify-content-center carousel slide mt-4 bg-dark"  id="carouselExampleSlidesOnly "  data-bs-ride="carousel">
                        <!-- <img style="border-radius:1rem;width: 90%;height:181px;" src="assets/img/produk/toraja.jpg" alt=""> -->
                            <div class=" carousel-inner">
                                <div class="carousel-item active " style="width: 100%;">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">
                                        <img src="assets/img/produk/Toraja.jpg" style="border-radius:1rem;width: 90%;height:181px; "  alt="...">
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">
                                        <img src="assets/img/map/map-indonesia-toraja.png"style="border-radius:1rem;width: 90%;height:181px;"  alt="...">
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">                            
                                        <img src="assets/img/produk/cupandpaperbag.jpg"style="border-radius:1rem;width: 90%;height:181px;"  alt="...">
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="category-name text-center mt-3 bold" style="color: white;">Aceh</div>
                    <div class="category-detail d-flex justify-content-center">
                        <p class="text-center poppins-light mt-3" style="font-size: 12px; width: 235px; color: white;">
                            Memiliki rasa earthy yang khas, dengan sentuhan rempah dan herbal.Ditanam di pegunungan Toraja, kopi Arabika ini punya karakter bold, low acidity, dan aroma eksotis yang sulit dilupakan.
                        </p>
                    </div>
                                 <div class="container align-items-center d-flex justify-content-center mt-2">
                        <div class="btn btn-primary d-flex justify-content-center text-align-center col align-items-center">
                            <i class="fi fi-rr-shopping-cart" style="font-style: normal;text-align:center"> keranjang</i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container m-auto gap-2 list-product row">
                <div class="col mx-auto card-product">
                    <div class="img d-flex justify-content-center carousel slide mt-4 bg-dark"  id="carouselExampleSlidesOnly "  data-bs-ride="carousel">
                        <!-- <img style="border-radius:1rem;width: 90%;height:181px;" src="assets/img/produk/toraja.jpg" alt=""> -->
                            <div class=" carousel-inner">
                                <div class="carousel-item active " style="width: 100%;">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">
                                        <img src="assets/img/produk/temanggung.jpg" style="border-radius:1rem;width: 90%;height:181px; "  alt="...">
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">
                                        <img src="assets/img/map/map-indonesia-temanggungjateng.png"style="border-radius:1rem;width: 90%;height:181px;"  alt="...">
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">                            
                                        <img src="assets/img/produk/foil-bag.jpg"style="border-radius:1rem;width: 90%;height:181px;"  alt="...">
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="category-name text-center mt-3 bold" style="color: white;">Flores -NTT</div>
                    <div class="category-detail d-flex justify-content-center">
                        <p class="text-center poppins-light mt-3" style="font-size: 12px; width: 235px; color: white;">
                            Memiliki rasa earthy yang khas, dengan sentuhan rempah dan herbal.Ditanam di pegunungan Toraja, kopi Arabika ini punya karakter bold, low acidity, dan aroma eksotis yang sulit dilupakan.
                        </p>
                    </div>
                                 <div class="container align-items-center d-flex justify-content-center mt-2">
                        <div class="btn btn-primary d-flex justify-content-center text-align-center col align-items-center">
                            <i class="fi fi-rr-shopping-cart" style="font-style: normal;text-align:center"> keranjang</i>
                        </div>
                    </div>
                </div>
                <div class="col card-product">
                         <<div class="img d-flex justify-content-center carousel slide bg-dark"  id="carouselExampleSlidesOnly "  data-bs-ride="carousel">
                        <!-- <img style="border-radius:1rem;width: 90%;height:181px;" src="assets/img/produk/toraja.jpg" alt=""> -->
                            <div class=" carousel-inner">
                                <div class="carousel-item active " style="width: 100%;">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">
                                        <img src="assets/img/produk/lampung.webp" style="border-radius:1rem;width: 90%;height:181px; "  alt="...">
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">
                                        <img src="assets/img/map/map-indonesia-lampung.png"style="border-radius:1rem;width: 90%;height:181px;"  alt="...">
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">                            
                                        <img src="assets/img/produk/cup.jpg"style="border-radius:1rem;width: 90%;height:181px;"  alt="...">
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="category-name text-center mt-3 bold" style="color: white;">Lampung - Sumatra Selatan</div>
                    <div class="category-detail d-flex justify-content-center">
                        <p class="text-center poppins-light mt-3" style="font-size: 12px; width: 235px; color: white;">
                            Memiliki rasa earthy yang khas, dengan sentuhan rempah dan herbal.Ditanam di pegunungan Toraja, kopi Arabika ini punya karakter bold, low acidity, dan aroma eksotis yang sulit dilupakan.
                        </p>
                    </div>
                                 <div class="container align-items-center d-flex justify-content-center mt-2">
                        <div class="btn btn-primary d-flex justify-content-center text-align-center col align-items-center">
                            <i class="fi fi-rr-shopping-cart" style="font-style: normal;text-align:center"> keranjang</i>
                        </div>
                    </div>
                </div>
                <div class="col card-product">
                     <div class="img d-flex justify-content-center carousel slide mt-4 bg-dark"  id="carouselExampleSlidesOnly "  data-bs-ride="carousel">
                        <!-- <img style="border-radius:1rem;width: 90%;height:181px;" src="assets/img/produk/toraja.jpg" alt=""> -->
                            <div class=" carousel-inner">
                                <div class="carousel-item active " style="width: 100%;">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">
                                        <img src="assets/img/produk/flores.jpg" style="border-radius:1rem;width: 90%;height:181px; "  alt="...">
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">
                                        <img src="assets/img/map/map-indonesia-flores.png"style="border-radius:1rem;width: 90%;height:181px;"  alt="...">
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="d-flex justify-content-center " style="width: 100%;height: 100%;">                            
                                        <img src="assets/img/produk/all.jpg"style="border-radius:1rem;width: 90%;height:181px;"  alt="...">
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="category-name text-center mt-3 bold" style="color: white;">Temanggung - Jawa Tengah</div>
                    <div class="category-detail d-flex justify-content-center">
                        <p class="text-center poppins-light mt-3" style="font-size: 12px; width: 235px; color: white;">
                            Memiliki rasa earthy yang khas, dengan sentuhan rempah dan herbal.Ditanam di pegunungan Toraja, kopi Arabika ini punya karakter bold, low acidity, dan aroma eksotis yang sulit dilupakan.
                        </p>
                    </div>
                                 <div class="container align-items-center d-flex justify-content-center mt-2">
                        <div class="btn btn-primary d-flex justify-content-center text-align-center col align-items-center">
                            <i class="fi fi-rr-shopping-cart" style="font-style: normal;text-align:center"> keranjang</i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="about" class="section-about pt-2" >
       <div class="container-product">
            <div class="header-section text-center jersey-25-regular primary mt-5">ABOUT</div>
            <div class="container col">
                <div class="container header-list"><h1 class="header-list jersey-25-regular" style="color: black;">> Tentang Kami</h1></div>
                <div class="deskripsi-project container-fluid d-flex ">
                <p class=" poppins-regular-italic fs-8" style="color: black;">"Jelajahi Rasa, Langkahkan Lidah ke Setiap Sudut Nusantara." Dari dataran tinggi Gayo hingga perbukitan Flores, kami menyajikan beragam kopi asli Indonesia dengan karakter unik masing-masing. Temukan favoritmu dan nikmati petualangan rasa dalam setiap seduhan.</p>
            </div>
            <div class="container col">
                <div class="container header-list"><h1 class="header-list jersey-25-regular" style="color: black;">> Misi Kami</h1></div>
                <div class="deskripsi-project container-fluid d-flex ">
                <p class=" poppins-regular-italic fs-8" style="color: black;">"Kami percaya bahwa kopi Indonesia punya rasa dan cerita yang luar biasa. Misi kami adalah menyatukan beragam rasa kopi dari seluruh nusantara dalam satu identitas brand — Kopi Kita — agar lebih mudah dikenal dan dinikmati oleh masyarakat luas, baik dalam negeri maupun luar negeri.</p>
            </div>
            <div class="container col">
                <div class="container header-list"><h1 class="header-list jersey-25-regular" style="color: black;">> Kenapa Rebranding</h1></div>
                <div class="deskripsi-project container-fluid d-flex ">
                <p class=" poppins-regular-italic fs-8" style="color: black;">Banyak petani dan produsen kopi lokal memiliki produk berkualitas, tapi kesulitan dalam pemasaran dan branding. Di sinilah kami hadir, sebagai jembatan yang membantu produk mereka tampil dengan wajah baru yang profesional, tanpa menghilangkan cita rasa dan cerita asli dari kopi tersebut.</p>
            </div>
        </div>
       </div>
    </section>
    <section id="about" class="section-about pt-2 bg-dark" >
        <div class="header-section text-center jersey-25-regular primary mt-5 ">footer</div>
        <div class="container-product d-flex row mx-auto" style="height: 320px; width:70vw">
            <div class="col" style="color:aliceblue">
                <ul>
                    <li>home</li>
                    <li>contact</li>
                    <li>shop</li>
                </ul>
            </div>
            <div class="col" style="color:aliceblue">
                <ul>
                    <li>09378297</li>
                    <li>kopikita@gmail.com</li>
                    <li>shop</li>
                </ul>
            </div>
            <div class="col" style="color:aliceblue">
                <ul>
                    <li>09378297</li>
                    <li>kopikita@gmail.com</li>
                    <li>shop</li>
                </ul>
            </div>
        </div>
    </section>
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="bootstrap/js/bootstrap.min.js"  crossorigin="anonymous"></script>
<script src="bootstrap/js/bootstrap.js"  crossorigin="anonymous"></script>
</body>
</html>
  