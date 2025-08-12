<!-- 
// session_start();
// include("../config/koneksi.php");

// $username = $_POST["username"];
// $email = $_POST["email"];
// $password = $_POST["password"];

// $cek = mysqli_query($conn, "SELECT * FROM users WHERE name ='$username' OR email = $email ");

// if (mysqli_num_rows($cek) == 0 ) {
//     $hashing = password_hash($password, PASSWORD_DEFAULT);
//     $insert = mysqli_query($conn, "INSERT INTO users (name, email, password) VALUES ('$username', '$email', '$hashing')"); 
//     if($insert){
//         echo("<script>
//                 alert('registrasi berhasil. Silahkan login');
//                 window.location.href = '../login.php';
//             </script>");
//             exit;
//     }else{
//        echo(mysqli_error($conn));
//     }
// } else {
//     echo("<script>
//                 alert('usernmae atau email sudah terpakai');
//                 window.location.href = '../register.php';
//             </script>");
//             exit;
// }
 -->


<?php
session_start();
include("../config/koneksi.php");

$username = $_POST["username"];
$email = $_POST["email"];
$password = $_POST["password"];
$role = "user";

// Cek user/email sudah ada atau belum
$stmt = $conn->prepare("SELECT * FROM users WHERE name = ? OR email = ?");
$stmt->bind_param("ss", $username, $email);  // 'ss' artinya 2 string
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $hashing = password_hash($password, PASSWORD_DEFAULT);

    // Simpan data user baru
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $hashing, $role);
    $success = $stmt->execute();

    if ($success) {
        echo "<script>
            alert('Registrasi berhasil. Silahkan login');
            window.location.href = '../login.php';
        </script>";
        exit;
    } else {
        echo "Gagal insert: " . $stmt->error;
    }

} else {
    echo "<script>
        alert('Username atau email sudah terpakai');
        window.location.href = '../register.php';
    </script>";
    exit;
}

?>

