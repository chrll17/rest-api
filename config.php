<?php
session_start();

$host = "localhost";
$dbname = "db_projek16_9_2025";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

//Periksa apakah sesi pengguna memiliki user_id. Jika ada, berarti user sudah login, kembalikan true; jika tidak, kembalikan false
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

//Periksa apakah sesi pengguna memiliki peran dan apakah peran tersebut adalah 'admin'. Jika ya, kembalikan true; jika tidak, false
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

//jika fungsi is_logged_in tidak terpenuhi maka arahkan ke login.php
function redirect_if_not_logged_in() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}
?>