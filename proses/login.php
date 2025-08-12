<?php
session_start(); 
include("../config/koneksi.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['username'];
    $password = $_POST['password'];

    // Ambil data user berdasarkan username
    $validasi = mysqli_query($conn, "SELECT * FROM users WHERE name = '$name'");

    if (mysqli_num_rows($validasi) > 0) {
        $data = mysqli_fetch_assoc($validasi);

        // Cek password
        if (password_verify($password, $data['password'])) {
            $_SESSION['isLogin'] = true;
            $_SESSION['username'] = $data['name'];
            $_SESSION['role'] = $data['role']; // contoh: admin/user

            // Arahkan berdasarkan role
            if ($data['role'] === "admin") {
                header("location: ../admin/dashboard.php");
                exit;
            } else {
                header("location: ../index.php");
                exit;
            }

        } else {
            echo "Password salah cuy!";
        }
    } else {
        echo "User nggak ditemukan!";
    }
}
?>
