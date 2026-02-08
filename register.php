<?php
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

// Cek apakah sudah ada admin di database
$check_admin = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'administrator'");
$admin_count = mysqli_fetch_assoc($check_admin)['total'];

// Jika belum ada admin, maka pendaftar pertama otomatis menjadi admin
$default_role = $admin_count == 0 ? 'administrator' : 'petugas';
$show_role_select = $admin_count == 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    
    // Tentukan role
    if ($admin_count == 0) {
        $role = 'administrator'; // Pendaftar pertama menjadi admin
    } else {
        $role = isset($_POST['role']) ? $_POST['role'] : 'petugas';
    }
    
    // Validasi
    if (empty($username) || empty($password) || empty($nama_lengkap)) {
        $error = 'Semua field harus diisi!';
    } elseif ($password !== $confirm_password) {
        $error = 'Password tidak cocok!';
    } else {
        // Cek username sudah ada
        $check_query = "SELECT id FROM users WHERE username = '$username'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = 'Username sudah digunakan!';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user
            $query = "INSERT INTO users (username, password, nama_lengkap, role) 
                     VALUES ('$username', '$hashed_password', '$nama_lengkap', '$role')";
            
            if (mysqli_query($conn, $query)) {
                $success = 'Registrasi berhasil! Silakan login.';
                
                // Jika ini adalah admin pertama, redirect ke login setelah 3 detik
                if ($role == 'administrator' && $admin_count == 0) {
                    header('refresh:3;url=login.php');
                }
            } else {
                $error = 'Registrasi gagal: ' . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Kasir</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <h2><i class="fas fa-user-plus"></i> Register Akun Baru</h2>
        
        <?php if ($admin_count == 0): ?>
            <div class="alert alert-success">
                <strong>Info:</strong> Ini adalah pendaftaran pertama. Anda akan menjadi Administrator.
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
                <?php if ($admin_count == 0): ?>
                    <br><small>Redirect ke halaman login dalam 3 detik...</small>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Username</label>
                <input type="text" name="username" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Password</label>
                <input type="password" name="password" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Konfirmasi Password</label>
                <input type="password" name="confirm_password" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-id-card"></i> Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required>
            </div>
            
            <?php if ($show_role_select): ?>
            <div class="form-group">
                <label><i class="fas fa-user-tag"></i> Role</label>
                <select name="role" required>
                    <option value="administrator">Administrator</option>
                    <option value="petugas">Petugas</option>
                </select>
                <small>Anda dapat memilih role karena ini adalah pendaftaran pertama.</small>
            </div>
            <?php else: ?>
            <input type="hidden" name="role" value="petugas">
            <div class="alert alert-success">
                <small>Akun yang didaftarkan akan menjadi <strong>Petugas</strong>. Hanya admin yang dapat membuat akun administrator.</small>
            </div>
            <?php endif; ?>
            
            <button type="submit" class="btn">
                <i class="fas fa-user-plus"></i> Register
            </button>
        </form>
        
        <p style="margin-top: 20px; text-align: center;">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>
    </div>
</body>
</html>