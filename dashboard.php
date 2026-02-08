<?php
require_once 'config/database.php';
checkLogin();

// Ambil data statistik berdasarkan role
if ($_SESSION['role'] == 'administrator') {
    $total_barang = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang");
    $total_barang = mysqli_fetch_assoc($total_barang)['total'];

    $total_transaksi = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi");
    $total_transaksi = mysqli_fetch_assoc($total_transaksi)['total'];

    $total_petugas = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'petugas'");
    $total_petugas = mysqli_fetch_assoc($total_petugas)['total'];

    $pendapatan_hari_ini = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM transaksi WHERE DATE(tanggal) = CURDATE()");
    $pendapatan_hari_ini = mysqli_fetch_assoc($pendapatan_hari_ini)['total'] ?? 0;
} else {
    // Untuk petugas, hanya tampilkan statistik sederhana
    $user_id = $_SESSION['user_id'];
    $transaksi_hari_ini = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi WHERE user_id = '$user_id' AND DATE(tanggal) = CURDATE()");
    $transaksi_hari_ini = mysqli_fetch_assoc($transaksi_hari_ini)['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Kasir</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">Sistem Kasir</div>
        <div class="sidebar-menu">
            <ul>
                <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                
                <?php if ($_SESSION['role'] == 'administrator'): ?>
                <li><a href="users.php"><i class="fas fa-users"></i> Kelola User</a></li>
                <li><a href="barang.php"><i class="fas fa-box"></i> Kelola Barang</a></li>
                <li><a href="laporan.php"><i class="fas fa-chart-bar"></i> Laporan</a></li>
                <?php else: ?>
                <li><a href="transaksi.php"><i class="fas fa-shopping-cart"></i> Transaksi</a></li>
                <li><a href="barang.php"><i class="fas fa-box"></i> Stok Barang</a></li>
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
            <h1>Dashboard <?php echo $_SESSION['role'] == 'administrator' ? 'Administrator' : 'Petugas'; ?></h1>
            
            <?php if ($_SESSION['role'] == 'administrator'): ?>
            <div class="dashboard-cards">
                <div class="card">
                    <h3><i class="fas fa-box"></i> Total Barang</h3>
                    <div class="number"><?php echo $total_barang; ?></div>
                </div>
                
                <div class="card">
                    <h3><i class="fas fa-shopping-cart"></i> Total Transaksi</h3>
                    <div class="number"><?php echo $total_transaksi; ?></div>
                </div>
                
                <div class="card">
                    <h3><i class="fas fa-users"></i> Total Petugas</h3>
                    <div class="number"><?php echo $total_petugas; ?></div>
                </div>
                
                <div class="card">
                    <h3><i class="fas fa-money-bill-wave"></i> Pendapatan Hari Ini</h3>
                    <div class="number">Rp <?php echo number_format($pendapatan_hari_ini, 0, ',', '.'); ?></div>
                </div>
            </div>
            
            <div class="table-container">
                <h2>Transaksi Terbaru</h2>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Petugas</th>
                            <th>Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT t.*, u.nama_lengkap 
                                  FROM transaksi t 
                                  JOIN users u ON t.user_id = u.id 
                                  ORDER BY t.tanggal DESC LIMIT 10";
                        $result = mysqli_query($conn, $query);
                        $no = 1;
                        
                        while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['kode_transaksi']; ?></td>
                            <td><?php echo date('d-m-Y H:i', strtotime($row['tanggal'])); ?></td>
                            <td><?php echo $row['nama_lengkap']; ?></td>
                            <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <?php else: ?>
            <div class="dashboard-cards">
                <div class="card">
                    <h3><i class="fas fa-shopping-cart"></i> Transaksi Hari Ini</h3>
                    <div class="number"><?php echo $transaksi_hari_ini; ?></div>
                    <a href="transaksi.php" class="btn" style="margin-top: 15px;">Buat Transaksi Baru</a>
                </div>
                
                <div class="card">
                    <h3><i class="fas fa-box"></i> Stok Barang</h3>
                    <p>Lihat ketersediaan barang</p>
                    <a href="barang.php" class="btn" style="margin-top: 15px;">Lihat Stok</a>
                </div>
            </div>
            
            <div class="table-container">
                <h2>Transaksi Anda Terbaru</h2>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Total Harga</th>
                            <th>Bayar</th>
                            <th>Kembalian</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM transaksi 
                                  WHERE user_id = '$user_id' 
                                  ORDER BY tanggal DESC LIMIT 10";
                        $result = mysqli_query($conn, $query);
                        $no = 1;
                        
                        while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['kode_transaksi']; ?></td>
                            <td><?php echo date('d-m-Y H:i', strtotime($row['tanggal'])); ?></td>
                            <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($row['bayar'], 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($row['kembalian'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>