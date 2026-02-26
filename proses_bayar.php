<?php
session_start();
include 'koneksi.php';

if (empty($_SESSION['keranjang']) || empty($_SESSION['id_user'])) {
    echo "<script>alert('Keranjang kosong atau sesi habis! Silakan login ulang.'); window.location='transaksi.php';</script>";
    exit;
}

$bayar = $_POST['bayar'];
$id_user = $_SESSION['id_user']; 

$total_bayar = 0;
foreach ($_SESSION['keranjang'] as $item) {
    $total_bayar += ($item['harga'] * $item['jumlah']);
}

if ($bayar < $total_bayar) {
    echo "<script>alert('Uang tidak cukup!'); window.history.back();</script>";
    exit;
}

$kembalian = $bayar - $total_bayar;
$no_faktur = "TRX-" . date('YmdHis');
$tgl_penjualan = date('Y-m-d H:i:s');

$conn->begin_transaction();

try {
    $stmt = $conn->prepare("INSERT INTO tb_penjualan (no_faktur, tgl_penjualan, id_user, total_bayar, bayar, kembalian) VALUES (?, ?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        throw new Exception("Gagal Prepare Header: " . $conn->error);
    }

    $stmt->bind_param("ssiddd", $no_faktur, $tgl_penjualan, $id_user, $total_bayar, $bayar, $kembalian);
    
    if (!$stmt->execute()) {
        throw new Exception("Gagal Execute Header: " . $stmt->error);
    }
    $stmt->close();

    foreach ($_SESSION['keranjang'] as $cart) {
        $id_barang = $cart['id_barang'];
        $jumlah    = $cart['jumlah'];
        $subtotal  = $cart['harga'] * $cart['jumlah'];

        $stmt_detail = $conn->prepare("INSERT INTO tb_detail_penjualan (no_faktur, id_barang, jumlah, subtotal) VALUES (?, ?, ?, ?)");
        
        if (!$stmt_detail) {
            throw new Exception("Gagal Prepare Detail: " . $conn->error);
        }

        $stmt_detail->bind_param("siid", $no_faktur, $id_barang, $jumlah, $subtotal);
        
        if (!$stmt_detail->execute()) {
            throw new Exception("Gagal Execute Detail: " . $stmt_detail->error);
        }
        $stmt_detail->close();

        $stmt_stok = $conn->prepare("UPDATE tb_barang SET stok = stok - ? WHERE id_barang = ?");
        
        if (!$stmt_stok) {
            throw new Exception("Gagal Prepare Stok: " . $conn->error);
        }

        $stmt_stok->bind_param("ii", $jumlah, $id_barang);
        
        if (!$stmt_stok->execute()) {
            throw new Exception("Gagal Update Stok: " . $stmt_stok->error);
        }
        $stmt_stok->close();
    }

    $conn->commit();

    unset($_SESSION['keranjang']);

    echo "<script>
            alert('Transaksi Berhasil! Kembalian: Rp " . number_format($kembalian) . "');
            window.location='cetak_struk.php?faktur=$no_faktur';
          </script>";

} catch (Exception $e) {
    $conn->rollback();
    echo "<script>alert('Transaksi Gagal: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
}
?>
