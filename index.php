<?php
session_start();
if (!isset($_SESSION['status'])) {
    header("Location: login.php");
    exit;
}

// Contoh data dummy (nanti bisa ambil dari database)
$totalHariIni = 1250000;
$totalTransaksi = 32;
$totalProduk = 120;
$totalLaba = 350000;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart POS Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            display:flex;
            background:#f1f5f9;
            transition:0.3s;
        }

        /* SIDEBAR */
        .sidebar {
            width:240px;
            height:100vh;
            background:#111827;
            color:white;
            padding:25px 20px;
            position:fixed;
        }

        /* LOGO */
        .logo-container {
            display:flex;
            align-items:center;
            gap:10px;
            margin-bottom:40px;
        }

        .logo {
            width:40px;
            height:40px;
            object-fit:contain;
        }

        .sidebar h2 {
            font-size:20px;
        }

        .sidebar a {
            display:block;
            color:#cbd5e1;
            text-decoration:none;
            margin-bottom:20px;
            transition:0.3s;
        }

        .sidebar a:hover {
            color:white;
            transform:translateX(5px);
        }

        /* MAIN */
        .main {
            margin-left:240px;
            padding:30px;
            width:100%;
        }

        /* TOPBAR */
        .topbar {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
        }

        .profile {
            background:white;
            padding:8px 15px;
            border-radius:20px;
            box-shadow:0 4px 10px rgba(0,0,0,0.05);
        }

        /* CARDS */
        .cards {
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));
            gap:20px;
            margin-bottom:40px;
        }

        .card {
            background:white;
            padding:20px;
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,0.05);
            transition:0.3s;
        }

        .card:hover {
            transform:translateY(-5px);
        }

        .card h3 {
            font-size:14px;
            color:#64748b;
            margin-bottom:10px;
        }

        .card h2 {
            font-size:22px;
            color:#111827;
        }

        /* DARK MODE */
        .dark {
            background:#0f172a;
            color:white;
        }

        .dark .card,
        .dark .profile {
            background:#1e293b;
            color:white;
        }

        .toggle-btn {
            cursor:pointer;
            background:#3b82f6;
            color:white;
            padding:6px 12px;
            border-radius:8px;
            border:none;
        }

        canvas {
            background:white;
            padding:20px;
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<div class="sidebar">
    
    <!-- LOGO SMART POS -->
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
        <h1>Halo Selamat Datang Di SmartPan<?= $_SESSION['nama'] ?> 👋</h1>
        <div>
            <button class="toggle-btn" onclick="toggleDark()">Dark Mode</button>
            <span class="profile"><?= $_SESSION['nama'] ?></span>
        </div>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Total Hari Ini</h3>
            <h2>Rp <?= number_format($totalHariIni,0,',','.') ?></h2>
        </div>
        <div class="card">
            <h3>Total Transaksi</h3>
            <h2><?= $totalTransaksi ?></h2>
        </div>
        <div class="card">
            <h3>Total Produk</h3>
            <h2><?= $totalProduk ?></h2>
        </div>
        <div class="card">
            <h3>Total Laba</h3>
            <h2>Rp <?= number_format($totalLaba,0,',','.') ?></h2>
        </div>
    </div>

    <h2 style="margin-bottom:15px;">Grafik Mingguan</h2>
    <canvas id="salesChart"></canvas>

</div>

<script>
function toggleDark(){
    document.body.classList.toggle("dark");
}

const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        datasets: [{
            label: 'Penjualan (Rp)',
            data: [500000, 700000, 600000, 800000, 900000, 750000, 1000000],
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59,130,246,0.2)',
            fill:true,
            tension:0.4
        }]
    }
});
</script>

</body>
</html>