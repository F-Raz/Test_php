<?php
require_once 'config/database.php';
checkLogin();

$error = '';
$success = '';

// Tambah Barang (hanya admin)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah']) && $_SESSION['role'] == 'administrator') {
    $kode_barang = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    
    $query = "INSERT INTO barang (kode_barang, nama_barang, harga, stok) 
              VALUES ('$kode_barang', '$nama_barang', '$harga', '$stok')";
    
    if (mysqli_query($conn, $query)) {
        $success = 'Barang berhasil ditambahkan!';
    } else {
        $error = 'Gagal menambahkan barang: ' . mysqli_error($conn);
    }
}

// Edit Barang (hanya admin)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit']) && $_SESSION['role'] == 'administrator') {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $kode_barang = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    
    $query = "UPDATE barang SET 
              kode_barang = '$kode_barang',
              nama_barang = '$nama_barang',
              harga = '$harga',
              stok = '$stok'
              WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        $success = 'Barang berhasil diupdate!';
    } else {
        $error = 'Gagal mengupdate barang: ' . mysqli_error($conn);
    }
}

// Hapus Barang (hanya admin)
if (isset($_GET['hapus']) && $_SESSION['role'] == 'administrator') {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    $query = "DELETE FROM barang WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        $success = 'Barang berhasil dihapus!';
    } else {
        $error = 'Gagal menghapus barang: ' . mysqli_error($conn);
    }
}

// Ambil data barang
$query = "SELECT * FROM barang ORDER BY nama_barang";
$result = mysqli_query($conn, $query);

// Ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit']) && $_SESSION['role'] == 'administrator') {
    $edit_id = mysqli_real_escape_string($conn, $_GET['edit']);
    $edit_query = mysqli_query($conn, "SELECT * FROM barang WHERE id = '$edit_id'");
    $edit_data = mysqli_fetch_assoc($edit_query);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $_SESSION['role'] == 'administrator' ? 'Kelola' : 'Stok'; ?> Barang - Sistem Kasir</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">Sistem Kasir</div>
        <div class="sidebar-menu">
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                
                <?php if ($_SESSION['role'] == 'administrator'): ?>
                <li><a href="users.php"><i class="fas fa-users"></i> Kelola User</a></li>
                <li><a href="barang.php" class="active"><i class="fas fa-box"></i> Kelola Barang</a></li>
                <li><a href="laporan.php"><i class="fas fa-chart-bar"></i> Laporan</a></li>
                <?php else: ?>
                <li><a href="transaksi.php"><i class="fas fa-shopping-cart"></i> Transaksi</a></li>
                <li><a href="barang.php" class="active"><i class="fas fa-box"></i> Stok Barang</a></li>
                <?php endif; ?>
                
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
            <h1><?php echo $_SESSION['role'] == 'administrator' ? 'Kelola' : 'Stok'; ?> Barang</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($_SESSION['role'] == 'administrator'): ?>
            <div class="form-container">
                <h2><?php echo $edit_data ? 'Edit Barang' : 'Tambah Barang Baru'; ?></h2>
                <form method="POST" action="">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                        <input type="hidden" name="edit" value="1">
                    <?php else: ?>
                        <input type="hidden" name="tambah" value="1">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Kode Barang *</label>
                        <input type="text" name="kode_barang" value="<?php echo $edit_data ? $edit_data['kode_barang'] : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Nama Barang *</label>
                        <input type="text" name="nama_barang" value="<?php echo $edit_data ? $edit_data['nama_barang'] : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Harga *</label>
                        <input type="number" name="harga" value="<?php echo $edit_data ? $edit_data['harga'] : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Stok *</label>
                        <input type="number" name="stok" value="<?php echo $edit_data ? $edit_data['stok'] : ''; ?>" required>
                    </div>
                    
                    <button type="submit" class="btn">
                        <?php echo $edit_data ? 'Update Barang' : 'Tambah Barang'; ?>
                    </button>
                    
                    <?php if ($edit_data): ?>
                        <a href="barang.php" class="btn" style="background: #718096;">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
            <?php endif; ?>
            
            <div class="table-container">
                <h2>Daftar Barang</h2>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <?php if ($_SESSION['role'] == 'administrator'): ?>
                            <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)):
                            $status = $row['stok'] > 10 ? 'Tersedia' : ($row['stok'] > 0 ? 'Hampir Habis' : 'Habis');
                            $status_class = $row['stok'] > 10 ? 'btn-success' : ($row['stok'] > 0 ? 'btn' : 'btn-danger');
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['kode_barang']; ?></td>
                            <td><?php echo $row['nama_barang']; ?></td>
                            <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td><?php echo $row['stok']; ?></td>
                            <td>
                                <span class="btn <?php echo $status_class; ?>" style="padding: 5px 10px;">
                                    <?php echo $status; ?>
                                </span>
                            </td>
                            <?php if ($_SESSION['role'] == 'administrator'): ?>
                            <td class="actions">
                                <a href="?edit=<?php echo $row['id']; ?>" class="btn">Edit</a>
                                <a href="?hapus=<?php echo $row['id']; ?>" class="btn btn-danger" 
                                   onclick="return confirm('Yakin ingin menghapus barang <?php echo $row['nama_barang']; ?>?')">Hapus</a>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>