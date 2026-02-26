<?php
include 'koneksi.php';
$no_faktur = $_GET['faktur'];

$sql = $conn->query("SELECT * FROM tb_penjualan JOIN tb_user ON tb_penjualan.id_user = tb_user.id_user WHERE no_faktur = '$no_faktur'");
$d = $sql->fetch_assoc();

if (!$d) { die("Data faktur tidak ditemukan"); }

$detail = $conn->query("SELECT * FROM tb_detail_penjualan JOIN tb_barang ON tb_detail_penjualan.id_barang = tb_barang.id_barang WHERE no_faktur = '$no_faktur'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk - <?= $d['no_faktur'] ?></title>
    <style>
        body { font-family: monospace; width: 300px; }
        .header, .footer { text-align: center; }
        .garis { border-bottom: 1px dashed black; margin: 10px 0; }
        table { width: 100%; font-size: 12px; }
        .kanan { text-align: right; }
    </style>
</head>
<body onload="window.print()"> 
    <div class="header">
        <h3>TOKO ELPAN</h3>
        Jl. Gandasoli, Pelabuhanratu No. 45<br>
        Telp: 083878365337
    </div>

    <div class="garis"></div>

    <table>
        <tr>
            <td>Faktur</td>
            <td class="kanan"><?= $d['no_faktur'] ?></td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td class="kanan"><?= date('d/m/Y H:i', strtotime($d['tgl_penjualan'])) ?></td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td class="kanan"><?= $d['nama_lengkap'] ?></td>
        </tr>
    </table>

    <div class="garis"></div>

    <table>
        <?php while ($r = $detail->fetch_assoc()) { ?>
        <tr>
            <td colspan="2"><?= $r['nama_barang'] ?></td>
        </tr>
        <tr>
            <td><?= $r['jumlah'] ?> x <?= number_format($r['harga_jual']) ?></td>
            <td class="kanan"><?= number_format($r['subtotal']) ?></td>
        </tr>
        <?php } ?>
    </table>

    <div class="garis"></div>

    <table>
        <tr>
            <td>Total</td>
            <td class="kanan">Rp <?= number_format($d['total_bayar']) ?></td>
        </tr>
        <tr>
            <td>Bayar</td>
            <td class="kanan">Rp <?= number_format($d['bayar']) ?></td>
        </tr>
        <tr>
            <td>Kembali</td>
            <td class="kanan">Rp <?= number_format($d['kembalian']) ?></td>
        </tr>
    </table>

    <div class="footer">
        <br>
        Terima Kasih<br>
        Barang yang dibeli tidak dapat ditukar
    </div>

</body>
</html>
