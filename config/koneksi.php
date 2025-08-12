<?php 

$servername = "localhost";
$username = "root";
$password = "";
$db_name = "ecommerce_kopikita";

$conn = mysqli_connect($servername, $username, $password, $db_name);


if(!$conn){
    die("koneksi gagal" . mysqli_connect_error());
}
?>