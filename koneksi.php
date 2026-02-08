<?php
session_start();

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'kasir_db';

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Fungsi untuk redirect berdasarkan role
function redirectBasedOnRole() {
    if (isset($_SESSION['user_id'])) {
        $role = $_SESSION['role'];
        header('Location: dashboard.php');
        exit();
    }
}

// Fungsi untuk memeriksa login
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
}

// Fungsi untuk memeriksa role admin
function checkAdmin() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'administrator') {
        header('Location: dashboard.php');
        exit();
    }
}
?>