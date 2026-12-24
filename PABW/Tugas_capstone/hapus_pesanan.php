
<?php
include "koneksi.php";

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($conn,
    "DELETE FROM pemesanan WHERE id_pemesanan = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: daftar_pesanan.php");
    exit;
}

die("Gagal menghapus pemesanan: " . mysqli_error($conn));
?>
