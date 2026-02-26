<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['tambah_barang'])) {
    $kode_barang = $_POST['kode_barang'];
    $qty_input   = 1;

    $sql = $conn->prepare("SELECT * FROM tb_barang WHERE kode_barang = ?");
    $sql->bind_param("s", $kode_barang);
    $sql->execute();
    $result = $sql->get_result();
    $b = $result->fetch_assoc();

    if ($b) {
        if ($b['stok'] > 0) {
            $id_barang = $b['id_barang'];
            if (isset($_SESSION['keranjang'][$id_barang])) {
                $_SESSION['keranjang'][$id_barang]['jumlah'] += $qty_input;
            } else {
                $_SESSION['keranjang'][$id_barang] = [
                    'id_barang' => $b['id_barang'],
                    'nama'      => $b['nama_barang'],
                    'harga'     => $b['harga_jual'],
                    'jumlah'    => $qty_input
                ];
            }
        } else {
            echo "<script>alert('Stok barang habis!');</script>";
        }
    } else {
        echo "<script>alert('Kode barang tidak ditemukan!');</script>";
    }
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    unset($_SESSION['keranjang'][$id]);
    header("Location: transaksi.php");
    exit;
}

if (isset($_GET['reset'])) {
    unset($_SESSION['keranjang']);
    header("Location: transaksi.php");
    exit;
}

$total_belanja = 0;
if (!empty($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $id => $item) {
        $total_belanja += $item['harga'] * $item['jumlah'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaksi - Smart POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Poppins',sans-serif; display:flex; background:#f1f5f9; transition:0.3s;}
        
        /* SIDEBAR */
        .sidebar{
            width:240px; height:100vh; background:#111827; color:white; padding:25px 20px; position:fixed;
        }
        .logo-container{display:flex; align-items:center; gap:10px; margin-bottom:50px;}
        .logo{width:40px; height:40px; object-fit:contain;}
        .sidebar h2{font-size:20px; font-weight:600;}
        .sidebar a{display:block; color:#cbd5e1; text-decoration:none; margin-bottom:20px; padding:8px 10px; border-radius:8px; transition:0.3s;}
        .sidebar a:hover{background:#1f2937; color:#3b82f6; transform:translateX(5px);}
        
        /* MAIN */
        .main{margin-left:240px; padding:30px; width:100%;}
        .topbar{display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;}
        .profile{background:white; padding:8px 15px; border-radius:20px; box-shadow:0 4px 10px rgba(0,0,0,0.05); font-weight:500;}
        .toggle-btn{cursor:pointer; background:#3b82f6; color:white; padding:6px 12px; border-radius:8px; border:none; margin-right:10px;}

        .container{display:flex; gap:20px; flex-wrap:wrap;}
        .box{background:white; border-radius:15px; padding:20px; flex:1; min-width:300px; box-shadow:0 10px 25px rgba(0,0,0,0.05);}
        input[type="text"], input[type="number"]{padding:10px; width:80%; border-radius:8px; border:1px solid #cbd5e1;}
        button{padding:10px; cursor:pointer; border-radius:8px; border:none;}
        .btn-bayar{background:#10b981; color:white; width:100%; font-size:18px;}
        .btn-hapus{background:#ef4444; color:white; text-decoration:none; padding:5px 8px; font-size:12px; border-radius:6px;}
        table{width:100%; border-collapse:collapse; margin-top:15px; border-radius:10px; overflow:hidden;}
        th, td{padding:12px 15px; text-align:left; border-bottom:1px solid #e2e8f0;}
        th{background:#3b82f6; color:white;}
        tr:hover{background:#f1f5f9;}
        .total-box{font-size:24px; font-weight:600; text-align:right; margin-bottom:15px;}

        .nav{margin-bottom:20px;}
        .nav a{color:#3b82f6; text-decoration:none; font-weight:500;}

        /* DARK MODE */
        .dark{background:#0f172a; color:white;}
        .dark .box{background:#1e293b; color:white;}
        .dark th{background:#2563eb;}
        .dark tr:hover{background:#334155;}
        .dark .profile{background:#1e293b; color:white;}
        .dark .btn-bayar{background:#059669;}
        .dark .btn-hapus{background:#dc2626;}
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
        <h1>Transaksi Penjualan</h1>
        <div>
            <button class="toggle-btn" onclick="toggleDark()">🌙 Dark Mode</button>
            <span class="profile"><?= $_SESSION['nama'] ?></span>
        </div>
    </div>

    <div class="nav">
        <a href="index.php">&laquo; Kembali ke Dashboard</a>
    </div>

    <div class="container">
        <div class="box">
            <form method="POST" action="">
                <input type="text" name="kode_barang" placeholder="Scan/Input Kode Barang..." autofocus required autocomplete="off">
                <button type="submit" name="tambah_barang">Input</button>
            </form>
            <br>
            <a href="transaksi.php?reset=true" style="color:red;">Reset Keranjang</a>

            <table>
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($_SESSION['keranjang'])): 
                        foreach($_SESSION['keranjang'] as $id => $item): 
                            $subtotal = $item['harga'] * $item['jumlah'];
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nama']) ?></td>
                        <td>Rp <?= number_format($item['harga']) ?></td>
                        <td><?= $item['jumlah'] ?></td>
                        <td>Rp <?= number_format($subtotal) ?></td>
                        <td><a href="transaksi.php?hapus=<?= $id ?>" class="btn-hapus">X</a></td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="5" align="center">Keranjang Kosong</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="box">
            <div class="total-box">Total: Rp <?= number_format($total_belanja) ?></div>
            <form method="POST" action="proses_bayar.php">
                <label>Bayar (Rp):</label><br>
                <input type="number" name="bayar" required min="<?= $total_belanja ?>">
                <br><br>
                <?php if($total_belanja>0): ?>
                <button type="submit" class="btn-bayar">BAYAR & CETAK</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<script>
function toggleDark(){
    document.body.classList.toggle("dark");
}
</script>

</body>
</html>