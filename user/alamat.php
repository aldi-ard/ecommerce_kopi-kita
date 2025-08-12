<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Alamat Pengguna</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jersey+20&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>  
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
       body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        .address-card {
            transition: all 0.3s ease;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            position: relative;
        }
        
        .address-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .address-type {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .home {
            background: #a5f3fc;
            color: #164e63;
        }
        
        .office {
            background: #bae6fd;
            color: #1e3a8a;
        }
        
        .other {
            background: #ddd6fe;
            color: #5b21b6;
        }
        
        .action-btn {
            transition: all 0.2s ease;
        }
        
        .action-btn:hover {
            transform: scale(1.1);
        }
        
        @media (max-width: 640px) {
            .address-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
  <div class="content" style="position:relative; width: 100vw;">
    <nav class="nav container-fluid d-flex justify-content-between align-items-center  px-5" >
        <div class="logo d-flex align-items-center gap-3">
            <div class="logo-item"></div>
            <div class="primary jersey-20-regular fs-5">KOPI <span style="color: white;">KITA</span></div>
        </div>
        <div class="navbar d-flex gap-5">
            <a href="../index.php" class="nav-items text-sm link-custom text-decoration-none primary">HOME</a>
            <a href="../index.php#product" class="nav-items text-sm link-custom text-decoration-none primary">PRODUCT</a>
            <a href="../index.php#about" class="nav-items text-sm link-custom text-decoration-none primary">ABOUT</a>
            <a href="../index.php#footer" class="nav-items text-sm link-custom text-decoration-none primary">CONTACT</a>
            <a href="#" class="nav-items text-sm link-custom text-decoration-none primary active">SHOP -></a>
        </div>
        <div >
            <i class="primary fi fi-rr-apps" class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions"></i>
        </div>
    </nav>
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
        <input type="submit" placeholder="logout" name="logout" class="btn btn-primary btn-custom jersey-20-regular" style="width: 80%;border: none;"/>
    </form>
</div>

    <div class="container mx-auto max-w-6xl pt-4">
        <header class="mb-12 text-center pt-4">
            <h1 class="text-4xl font-bold text-gray-800 mb-2 pt-4">Daftar Alamat </h1>
            <p class="text-gray-600">Kelola dan lihat alamat-alamat yang tersimpan</p>
        </header>
        
        <div class="grid gap-8 address-grid md:grid-cols-2 lg:grid-cols-3">
            <!-- Card Alamat 1 -->
            <div class="address-card">
                <div class="address-type home">Rumah</div>
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/d2966eba-5837-442a-8e56-d2ab2b5f3be5.png" alt="Potret wajah pria dewasa dengan rambut hitam dan kacamata formal" class="w-12 h-12 rounded-full object-cover mr-4">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800">Budi Santoso</h2>
                            <p class="text-sm text-gray-500">Primadana Property</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium">Alamat Lengkap:</p>
                                <p class="text-gray-700">Jl. Merdeka No. 123, RT 05/RW 02, Kel. Sukasari, Kec. Sukajadi</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-city text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium">Kota/Kabupaten:</p>
                                <p class="text-gray-700">Bandung, Jawa Barat</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-mail-bulk text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium">Kode Pos:</p>
                                <p class="text-gray-700">40123</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-phone-alt text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium">Telepon:</p>
                                <p class="text-gray-700">081234567890</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-2 mt-6">
                        <button class="action-btn text-blue-500 hover:text-blue-700">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn text-red-500 hover:text-red-700">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Card Alamat 2 -->
            <div class="address-card">
                <div class="address-type office">Kantor</div>
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/340b6734-ad7f-46c4-a9c0-3b8652138e32.png" alt="Potret wajah wanita profesional dengan rambut pendek dan senyum ramah" class="w-12 h-12 rounded-full object-cover mr-4">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800">Ani Wijaya</h2>
                            <p class="text-sm text-gray-500">Digital Innovation Inc.</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium">Alamat Lengkap:</p>
                                <p class="text-gray-700">Jl. Sudirman No. 456, Gedung Menara Sejahtera Lt. 15</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-city text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium">Kota/Kabupaten:</p>
                                <p class="text-gray-700">Jakarta Pusat, DKI Jakarta</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-mail-bulk text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium">Kode Pos:</p>
                                <p class="text-gray-700">10230</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-phone-alt text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium">Telepon:</p>
                                <p class="text-gray-700">087654321098</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-2 mt-6">
                        <button class="action-btn text-blue-500 hover:text-blue-700">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn text-red-500 hover:text-red-700">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Card Alamat 3 -->
            <div class="address-card">
                <div class="address-type other">Lainnya</div>
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/305d98cd-4f3a-4e48-8214-fa36d7ad4f03.png" alt="Potret wajah pria paruh baya dengan kumis dan ekspresi serius" class="w-12 h-12 rounded-full object-cover mr-4">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800">Cahyo Pratama</h2>
                            <p class="text-sm text-gray-500">Independen</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium">Alamat Lengkap:</p>
                                <p class="text-gray-700">Perumahan Griya Alam Sentosa Blok A7 No. 15</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-city text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium">Kota/Kabupaten:</p>
                                <p class="text-gray-700">Depok, Jawa Barat</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-mail-bulk text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium">Kode Pos:</p>
                                <p class="text-gray-700">16432</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-phone-alt text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium">Telepon:</p>
                                <p class="text-gray-700">082112345678</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-2 mt-6">
                        <button class="action-btn text-blue-500 hover:text-blue-700">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn text-red-500 hover:text-red-700">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tombol Tambah Alamat -->
        <div class="text-center mt-12">
            <button class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-3 px-6 rounded-full shadow-lg transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                <i class="fas fa-plus mr-2"></i> Tambah Alamat Baru
            </button>
        </div>
    </div>

    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <h2 class="text-xl font-bold mb-4">Edit Alamat</h2>
            <form id="addressForm">
                <input type="hidden" id="editId">
                <div class="grid gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 mb-2">Nama</label>
                        <input type="text" id="editName" class="w-full px-3 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Alamat Lengkap</label>
                        <textarea id="editAddress" class="w-full px-3 py-2 border rounded-lg"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 mb-2">Kota</label>
                            <input type="text" id="editCity" class="w-full px-3 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Kode Pos</label>
                            <input type="text" id="editPostal" class="w-full px-3 py-2 border rounded-lg">
                        </div>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Jenis Alamat</label>
                        <select id="editType" class="w-full px-3 py-2 border rounded-lg">
                            <option value="home">Rumah</option>
                            <option value="office">Kantor</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" id="cancelEdit" class="px-4 py-2 border rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>
        <!-- Tombol Tambah Alamat -->
     
    </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editModal = document.getElementById('editModal');
            // Fungsi untuk menangani klik tombol edit
            document.querySelectorAll('.action-btn .fa-edit').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const card = this.closest('.address-card');
                    const name = card.querySelector('h2').textContent;
                    const type = card.querySelector('.address-type').textContent.toLowerCase();
                    
                    document.getElementById('editName').value = name;
                    document.getElementById('editAddress').value = card.querySelector('.text-gray-700').textContent;
                    document.getElementById('editCity').value = card.querySelectorAll('.text-gray-700')[1].textContent.split(',')[0].trim();
                    document.getElementById('editPostal').value = card.querySelectorAll('.text-gray-700')[2].textContent;
                    document.getElementById('editType').value = type;
                    
                    card.dataset.id = 'temp-id-' + Date.now();
                    document.getElementById('editId').value = card.dataset.id;
                    
                    editModal.classList.remove('hidden');
                });
            });

            document.getElementById('cancelEdit').addEventListener('click', function() {
                editModal.classList.add('hidden');
            });
            
            // Fungsi untuk menangani klik tombol hapus
            document.querySelectorAll('.action-btn .fa-trash-alt').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const card = this.closest('.address-card');
                    const name = card.querySelector('h2').textContent;
                    if(confirm(`Apakah Anda yakin ingin menghapus alamat ${name}?`)) {
                        card.style.opacity = '0';
                        setTimeout(() => {
                            card.remove();
                        }, 300);
                    }
                });
            });
            
            // Fungsi untuk tombol tambah
            document.getElementById('addressForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const id = document.getElementById('editId').value;
                const card = document.querySelector(`[data-id="${id}"]`);
                
                if (card) {
                    // Update existing card
                    card.querySelector('h2').textContent = document.getElementById('editName').value;
                    card.querySelector('.text-gray-700').textContent = document.getElementById('editAddress').value;
                    card.querySelectorAll('.text-gray-700')[1].textContent = document.getElementById('editCity').value + ', Jawa Barat';
                    card.querySelectorAll('.text-gray-700')[2].textContent = document.getElementById('editPostal').value;
                    
                    // Update address type
                    const type = document.getElementById('editType').value;
                    const typeText = document.getElementById('editType').options[document.getElementById('editType').selectedIndex].text;
                    const typeBadge = card.querySelector('.address-type');
                    typeBadge.className = `address-type ${type}`;
                    typeBadge.textContent = typeText;
                } else {
                    // Add new card (implementation continued below)
                    addNewAddressCard({
                        id: id,
                        name: document.getElementById('editName').value,
                        address: document.getElementById('editAddress').value,
                        city: document.getElementById('editCity').value,
                        postal: document.getElementById('editPostal').value,
                        type: document.getElementById('editType').value
                    });
                }
                
                editModal.classList.add('hidden');
            });

            function addNewAddressCard(data) {
                const grid = document.querySelector('.address-grid');
                const newCard = document.createElement('div');
                newCard.className = 'address-card';
                newCard.dataset.id = data.id;
                newCard.innerHTML = `
                    <div class="address-type ${data.type}">${document.getElementById('editType').options[document.getElementById('editType').selectedIndex].text}</div>
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <img src="https://placehold.co/100x100" alt="Potret pengguna baru" class="w-12 h-12 rounded-full object-cover mr-4">
                            <div>
                                <h2 class="text-xl font-semibold text-gray-800">${data.name}</h2>
                                <p class="text-sm text-gray-500">Alamat Baru</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-start">
                                <i class="fas fa-map-marker-alt text-blue-500 mt-1 mr-3"></i>
                                <div>
                                    <p class="font-medium">Alamat Lengkap:</p>
                                    <p class="text-gray-700">${data.address}</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-city text-blue-500 mt-1 mr-3"></i>
                                <div>
                                    <p class="font-medium">Kota/Kabupaten:</p>
                                    <p class="text-gray-700">${data.city}, Jawa Barat</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-mail-bulk text-blue-500 mt-1 mr-3"></i>
                                <div>
                                    <p class="font-medium">Kode Pos:</p>
                                    <p class="text-gray-700">${data.postal}</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end space-x-2 mt-6">
                            <button class="action-btn text-blue-500 hover:text-blue-700">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn text-red-500 hover:text-red-700">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                `;
                grid.appendChild(newCard);
                bindCardEvents(newCard);
            }

            function bindCardEvents(card) {
                card.querySelector('.action-btn .fa-edit').addEventListener('click', function(e) {
                    e.stopPropagation();
                    const name = card.querySelector('h2').textContent;
                    const type = card.querySelector('.address-type').textContent.toLowerCase();
                    
                    document.getElementById('editName').value = name;
                    document.getElementById('editAddress').value = card.querySelector('.text-gray-700').textContent;
                    document.getElementById('editCity').value = card.querySelectorAll('.text-gray-700')[1].textContent.split(', ')[0];
                    document.getElementById('editPostal').value = card.querySelectorAll('.text-gray-700')[2].textContent;
                    document.getElementById('editType').value = type;
                    document.getElementById('editId').value = card.dataset.id;
                    
                    editModal.classList.remove('hidden');
                });

                card.querySelector('.action-btn .fa-trash-alt').addEventListener('click', function(e) {
                    e.stopPropagation();
                    const name = card.querySelector('h2').textContent;
                    if(confirm(`Apakah Anda yakin ingin menghapus alamat ${name}?`)) {
                        card.style.opacity = '0';
                        setTimeout(() => {
                            card.remove();
                        }, 300);
                    }
                });
            }

            document.querySelector('button.bg-blue-500').addEventListener('click', function() {
                document.getElementById('editId').value = '';
                document.getElementById('editName').value = '';
                document.getElementById('editAddress').value = '';
                document.getElementById('editCity').value = '';
                document.getElementById('editPostal').value = '';
                document.getElementById('editType').value = 'home';
                editModal.classList.remove('hidden');
            });
            
            // Animasi hover untuk card
            document.querySelectorAll('.address-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>
</html>

