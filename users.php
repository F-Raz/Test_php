<?php
require_once 'config/database.php';
checkLogin();
checkAdmin();

$error = '';
$success = '';

// Tambah User
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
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
            $success = 'User berhasil ditambahkan!';
        } else {
            $error = 'Gagal menambahkan user: ' . mysqli_error($conn);
        }
    }
}

// Edit User
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
    // Update data
    $query = "UPDATE users SET nama_lengkap = '$nama_lengkap', role = '$role' WHERE id = '$id'";
    
    // Jika password diisi, update password juga
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $query = "UPDATE users SET nama_lengkap = '$nama_lengkap', role = '$role', password = '$password' WHERE id = '$id'";
    }
    
    if (mysqli_query($conn, $query)) {
        $success = 'User berhasil diupdate!';
    } else {
        $error = 'Gagal mengupdate user: ' . mysqli_error($conn);
    }
}

// Hapus User
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    
    // Cek jika user adalah admin terakhir
    $check_admin = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'administrator'");
    $admin_count = mysqli_fetch_assoc($check_admin)['total'];
    
    // Cek jika user yang akan dihapus adalah admin
    $user_query = mysqli_query($conn, "SELECT role FROM users WHERE id = '$id'");
    $user_data = mysqli_fetch_assoc($user_query);
    
    if ($user_data['role'] == 'administrator' && $admin_count <= 1) {
        $error = 'Tidak dapat menghapus admin terakhir!';
    } else {
        $query = "DELETE FROM users WHERE id = '$id' AND id != 1"; // Jangan hapus admin default
        
        if (mysqli_query($conn, $query)) {
            if (mysqli_affected_rows($conn) > 0) {
                $success = 'User berhasil dihapus!';
            } else {
                $error = 'Tidak dapat menghapus admin default!';
            }
        } else {
            $error = 'Gagal menghapus user: ' . mysqli_error($conn);
        }
    }
}

// Ambil data users
$query = "SELECT * FROM users ORDER BY role, nama_lengkap";
$result = mysqli_query($conn, $query);

// Ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = mysqli_real_escape_string($conn, $_GET['edit']);
    $edit_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$edit_id'");
    $edit_data = mysqli_fetch_assoc($edit_query);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Sistem Kasir</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">Sistem Kasir</div>
        <div class="sidebar-menu">
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="users.php" class="active"><i class="fas fa-users"></i> Kelola User</a></li>
                <li><a href="barang.php"><i class="fas fa-box"></i> Kelola Barang</a></li>
                <li><a href="laporan.php"><i class="fas fa-chart-bar"></i> Laporan</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
    </div>
    
    <div class="main-content">
        <div class="header">
            <div class="navbar">
                <div class="user-info">
                    <span>Halo, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong> (<?php echo $_SESSION['role']; ?>)</span>
                </div>
            </div>
        </div>
        
        <div class="container">
            <h1>Kelola User</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <h2><?php echo $edit_data ? 'Edit User' : 'Tambah User Baru'; ?></h2>
                <form method="POST" action="">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                        <input type="hidden" name="edit" value="1">
                    <?php else: ?>
                        <input type="hidden" name="tambah" value="1">
                    <?php endif; ?>
                    
                    <?php if (!$edit_data): ?>
                    <div class="form-group">
                        <label>Username *</label>
                        <input type="text" name="username" value="<?php echo $edit_data ? $edit_data['username'] : ''; ?>" <?php echo $edit_data ? 'readonly' : 'required'; ?>>
                    </div>
                    
                    <div class="form-group">
                        <label>Password *</label>
                        <input type="password" name="password" <?php echo $edit_data ? '' : 'required'; ?>>
                        <?php if ($edit_data): ?>
                            <small>Kosongkan jika tidak ingin mengubah password</small>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Nama Lengkap *</label>
                        <input type="text" name="nama_lengkap" value="<?php echo $edit_data ? $edit_data['nama_lengkap'] : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Role *</label>
                        <select name="role" required>
                            <option value="petugas" <?php echo ($edit_data && $edit_data['role'] == 'petugas') ? 'selected' : ''; ?>>Petugas</option>
                            <option value="administrator" <?php echo ($edit_data && $edit_data['role'] == 'administrator') ? 'selected' : ''; ?>>Administrator</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn">
                        <?php echo $edit_data ? 'Update User' : 'Tambah User'; ?>
                    </button>
                    
                    <?php if ($edit_data): ?>
                        <a href="users.php" class="btn" style="background: #718096;">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <div class="table-container">
                <h2>Daftar User</h2>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Role</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['username']; ?></td>
                            <td><?php echo $row['nama_lengkap']; ?></td>
                            <td>
                                <span class="btn <?php echo $row['role'] == 'administrator' ? 'btn-success' : ''; ?>" style="padding: 5px 10px;">
                                    <?php echo $row['role']; ?>
                                </span>
                            </td>
                            <td><?php echo date('d-m-Y', strtotime($row['created_at'])); ?></td>
                            <td class="actions">
                                <a href="?edit=<?php echo $row['id']; ?>" class="btn">Edit</a>
                                <?php if ($row['id'] != 1): ?>
                                    <a href="?hapus=<?php echo $row['id']; ?>" class="btn btn-danger" 
                                       onclick="return confirm('Yakin ingin menghapus user <?php echo $row['nama_lengkap']; ?>?')">Hapus</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>