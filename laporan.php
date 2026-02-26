<?php
include 'koneksi.php';
session_start();
if (!isset($_SESSION['status'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan - Smart POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Poppins',sans-serif; display:flex; background:#f1f5f9; transition:0.3s;}

        /* SIDEBAR */
        .sidebar{width:240px;height:100vh;background:#111827;color:white;padding:25px 20px;position:fixed;}
        .logo-container{display:flex;align-items:center;gap:10px;margin-bottom:50px;}
        .logo{width:40px;height:40px;object-fit:contain;}
        .sidebar h2{font-size:20px;font-weight:600;}
        .sidebar a{display:block;color:#cbd5e1;text-decoration:none;margin-bottom:20px;padding:8px 10px;border-radius:8px;transition:0.3s;}
        .sidebar a:hover{background:#1f2937;color:#3b82f6;transform:translateX(5px);}

        /* MAIN */
        .main{margin-left:240px;padding:30px;width:100%;}
        .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;}
        .profile{background:white;padding:8px 15px;border-radius:20px;box-shadow:0 4px 10px rgba(0,0,0,0.05);font-weight:500;}
        .toggle-btn{cursor:pointer;background:#3b82f6;color:white;padding:6px 12px;border-radius:8px;border:none;margin-right:10px;}

        h2,h3{margin-bottom:15px;}
        .nav{margin-bottom:20px;}
        .nav a{color:#3b82f6;text-decoration:none;font-weight:500;}

        .filter-box{background:white;padding:20px;border-radius:15px;box-shadow:0 10px 25px rgba(0,0,0,0.05);margin-bottom:30px;}
        .filter-box input{padding:10px;margin-right:10px;border-radius:8px;border:1px solid #cbd5e1;}
        .filter-box button, .filter-box a{padding:8px 12px;border:none;border-radius:8px;text-decoration:none;}
        .filter-box button{background:#3b82f6;color:white;cursor:pointer;}
        .filter-box a{background:#ef4444;color:white;}

        table{width:100%;border-collapse:collapse;border-radius:10px;overflow:hidden;box-shadow:0 10px 25px rgba(0,0,0,0.05);}
        th,td{padding:12px 15px;text-align:left;border-bottom:1px solid #e2e8f0;}
        th{background:#3b82f6;color:white;}
        tr:hover{background:#f1f5f9;}
        tfoot th{background:#f3f4f6;text-align:right;}

        /* DARK MODE */
        .dark{background:#0f172a;color:white;}
        .dark .filter-box, .dark table{background:#1e293b;color:white;}
        .dark th{background:#2563eb;}
        .dark tr:hover{background:#334155;}
        .dark .profile{background:#1e293b;color:white;}
        .dark .filter-box button{background:#2563eb;}
        .dark .filter-box a{background:#dc2626;}
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo-container">
        <img src="assets/logo.png" alt="Logo Smart POS" class="logo">
        <h2>SmartPan</h2>
    </div>
    <a href="index.php">Dashboard</a>
    <a href="transaksi.php">Transaksi</a>
    <a href="barang.php">Kelola Barang</a>
    <a href="laporan.php">Laporan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="topbar">
        <h1>Laporan Penjualan</h1>
        <div>
            <button class="toggle-btn" onclick="toggleDark()">🌙 Dark Mode</button>
            <span class="profile"><?= $_SESSION['nama'] ?></span>
        </div>
    </div>

    <div class="nav">
        <a href="index.php">&laquo; Kembali ke Dashboard</a>
    </div>

    <div class="filter-box">
        <form method="GET">
            Mulai: <input type="date" name="tgl_awal" required>
            Sampai: <input type="date" name="tgl_akhir" required>
            <button type="submit">Tampilkan</button>
            <a href="laporan.php">Reset</a>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Faktur</th>
                <th>Barang</th>
                <th>Kasir</th>
                <th>Jumlah</th>
                <th>Harga Jual</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total_pendapatan = 0;

            $query = "SELECT p.tgl_penjualan, p.no_faktur, u.nama_lengkap, b.nama_barang, dp.jumlah, b.harga_jual, dp.subtotal 
                      FROM tb_penjualan p
                      JOIN tb_detail_penjualan dp ON p.no_faktur = dp.no_faktur
                      JOIN tb_barang b ON dp.id_barang = b.id_barang
                      JOIN tb_user u ON p.id_user = u.id_user";

            if (isset($_GET['tgl_awal']) && isset($_GET['tgl_akhir'])) {
                $tgl_awal = $_GET['tgl_awal'];
                $tgl_akhir = $_GET['tgl_akhir'];
                $query .= " WHERE p.tgl_penjualan BETWEEN '$tgl_awal 00:00:00' AND '$tgl_akhir 23:59:59'";
            } else {
                $query .= " ORDER BY p.tgl_penjualan DESC LIMIT 50";
            }

            $sql = $conn->query($query);

            while ($row = $sql->fetch_assoc()):
                $total_pendapatan += $row['subtotal'];
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d/m/Y H:i', strtotime($row['tgl_penjualan'])) ?></td>
                <td><?= $row['no_faktur'] ?></td>
                <td><?= $row['nama_barang'] ?></td>
                <td><?= $row['nama_lengkap'] ?></td>
                <td><?= $row['jumlah'] ?></td>
                <td>Rp <?= number_format($row['harga_jual']) ?></td>
                <td>Rp <?= number_format($row['subtotal']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="7" style="text-align:right">Total Pendapatan</th>
                <th>Rp <?= number_format($total_pendapatan) ?></th>
            </tr>
        </tfoot>
    </table>
</div>

<script>
function toggleDark(){
    document.body.classList.toggle("dark");
}
</script>

</body>
</html>