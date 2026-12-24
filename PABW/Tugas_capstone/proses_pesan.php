
<?php
include "koneksi.php";

$id_paket = $_POST['id_paket'];
$nama = $_POST['nama_pemesan'];
$no_hp = $_POST['no_hp'];
$tanggal = $_POST['tanggal_wisata'];
$jumlah = (int) $_POST['jumlah_orang'];

// Ambil harga paket dari database
$query = mysqli_prepare($conn, 
    "SELECT harga FROM paket_wisata WHERE id_paket = ?"
);
mysqli_stmt_bind_param($query, "i", $id_paket);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$paket = mysqli_fetch_assoc($result);

if (!$paket || $jumlah < 1) {
    die("Data pemesanan tidak valid.");
}

$harga = (float) $paket['harga'];
$total = $harga * $jumlah;

// Simpan pemesanan
$stmt = mysqli_prepare($conn, 
    "INSERT INTO pemesanan
    (nama_pemesan, no_hp, id_paket, tanggal_wisata, jumlah_orang, total_harga)
    VALUES (?, ?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt, "ssisid",
    $nama, $no_hp, $id_paket, $tanggal, $jumlah, $total
);

if (mysqli_stmt_execute($stmt)) {
    echo "Pemesanan berhasil disimpan!";
} else {
    echo "Pemesanan gagal: " . mysqli_error($conn);
}
?>
