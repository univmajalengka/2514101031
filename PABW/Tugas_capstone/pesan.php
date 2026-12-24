<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM paket_wisata WHERE id_paket = '$id'");
$paket = mysqli_fetch_assoc($query);

if (!$paket) {
    die("Paket wisata tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pemesanan Wisata</title>
</head>
<body>

<h2>Form Pemesanan Wisata</h2>

<h3><?php echo htmlspecialchars($paket['nama_paket']); ?></h3>

<p>
    Harga: Rp<?php echo number_format($paket['harga'], 0, ',', '.'); ?>
</p>

 <form action="proses_pesan.php" method="POST">

    <input type="hidden" name="id_paket"
           value="<?php echo $paket['id_paket']; ?>">

    <input type="hidden" name="harga"
           value="<?php echo $paket['harga']; ?>">

    <label>Nama Pemesan</label><br>
    <input type="text" name="nama_pemesan" required>
    <br><br>

    <label>Nomor HP</label><br>
    <input type="text" name="no_hp" required>
    <br><br>

    <label>Tanggal Wisata</label><br>
    <input type="date" name="tanggal_wisata" required>
    <br><br>

    <label>Jumlah Orang</label><br>
    <input type="number" name="jumlah_orang" min="1" required>
    <br><br>

    <button type="submit">Kirim Pemesanan</button>

</form>

</body>
</html>