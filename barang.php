<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status'])) {
    header("Location: login.php");
    exit;
}

// Tambah barang
if (isset($_POST['simpan'])) {
    $kode   = $_POST['kode_barang'];
    $nama   = $_POST['nama_barang'];
    $beli   = $_POST['harga_beli'];
    $jual   = $_POST['harga_jual'];
    $stok   = $_POST['stok'];

    $cek = $conn->query("SELECT * FROM tb_barang WHERE kode_barang = '$kode'");
    if($cek->num_rows > 0){
        echo "<script>alert('Kode barang sudah ada!');</script>";
    } else {
        $sql = "INSERT INTO tb_barang (kode_barang, nama_barang, harga_beli, harga_jual, stok) 
                VALUES ('$kode', '$nama', '$beli', '$jual', '$stok')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Data Berhasil Disimpan!'); window.location='barang.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

// Hapus barang
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM tb_barang WHERE id_barang = '$id'");
    echo "<script>alert('Data Dihapus!'); window.location='barang.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Barang - Smart POS</title>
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

        .form-box{background:white;padding:20px;border-radius:15px;box-shadow:0 10px 25px rgba(0,0,0,0.05);margin-bottom:30px;}
        .form-box input{padding:10px;margin:8px 0;width:100%;border-radius:8px;border:1px solid #cbd5e1;}
        .form-box button{padding:10px 15px;background:#10b981;color:white;border:none;border-radius:8px;cursor:pointer;}

        table{width:100%;border-collapse:collapse;border-radius:10px;overflow:hidden;box-shadow:0 10px 25px rgba(0,0,0,0.05);}
        th,td{padding:12px 15px;text-align:left;border-bottom:1px solid #e2e8f0;}
        th{background:#3b82f6;color:white;}
        tr:hover{background:#f1f5f9;}
        .btn-hapus{background:#ef4444;color:white;text-decoration:none;padding:5px 8px;font-size:12px;border-radius:6px;}

        .nav{margin-bottom:20px;}
        .nav a{color:#3b82f6;text-decoration:none;font-weight:500;}

        /* DARK MODE */
        .dark{background:#0f172a;color:white;}
        .dark .form-box{background:#1e293b;color:white;}
        .dark th{background:#2563eb;}
        .dark tr:hover{background:#334155;}
        .dark .profile{background:#1e293b;color:white;}
        .dark .btn-hapus{background:#dc2626;}
        .dark .form-box button{background:#059669;}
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
        <h1>Kelola Barang</h1>
        <div>
            <button class="toggle-btn" onclick="toggleDark()">🌙 Dark Mode</button>
            <span class="profile"><?= $_SESSION['nama'] ?></span>
        </div>
    </div>

    <div class="nav">
        <a href="index.php">&laquo; Kembali ke Dashboard</a>
    </div>

    <div class="form-box">
        <h3>Tambah Barang Baru</h3>
        <form method="POST">
            <label>Kode Barang (Barcode):</label>
            <input type="text" name="kode_barang" required placeholder="Contoh: BRG001">

            <label>Nama Barang:</label>
            <input type="text" name="nama_barang" required placeholder="Contoh: Pensil 2B">

            <label>Harga Beli (Modal):</label>
            <input type="number" name="harga_beli" required>

            <label>Harga Jual:</label>
            <input type="number" name="harga_jual" required>

            <label>Stok Awal:</label>
            <input type="number" name="stok" required>

            <button type="submit" name="simpan">SIMPAN DATA</button>
        </form>
    </div>

    <h3>Daftar Stok Barang</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $sql = $conn->query("SELECT * FROM tb_barang ORDER BY id_barang DESC");
            while ($row = $sql->fetch_assoc()):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['kode_barang'] ?></td>
                <td><?= $row['nama_barang'] ?></td>
                <td>Rp <?= number_format($row['harga_beli']) ?></td>
                <td>Rp <?= number_format($row['harga_jual']) ?></td>
                <td><?= $row['stok'] ?></td>
                <td>
                    <a href="barang.php?hapus=<?= $row['id_barang'] ?>" class="btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
function toggleDark(){
    document.body.classList.toggle("dark");
}
</script>

</body>
</html>