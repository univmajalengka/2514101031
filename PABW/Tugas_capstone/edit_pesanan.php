
<?php
include "koneksi.php";

$id = (int) $_GET['id'];

$query = mysqli_prepare($conn,
    "SELECT * FROM pemesanan WHERE id_pemesanan = ?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data pemesanan tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pemesanan</title>
</head>
<body>

<h2>Edit Pemesanan Wisata</h2>

<form action="update_pesanan.php" method="POST">

    <input type="hidden" name="id"
           value="<?php echo $data['id_pemesanan']; ?>">

    <label>Nama Pemesan</label><br>
    <input type="text" name="nama_pemesan"
           value="<?php echo htmlspecialchars($data['nama_pemesan']); ?>"
           required>
    <br><br>

    <label>Nomor HP</label><br>
    <input type="text" name="no_hp"
           value="<?php echo htmlspecialchars($data['no_hp']); ?>"
           required>
    <br><br>

    <label>Tanggal Wisata</label><br>
    <input type="date" name="tanggal_wisata"
           value="<?php echo $data['tanggal_wisata']; ?>"
           required>
    <br><br>

    <label>Jumlah Orang</label><br>
    <input type="number" name="jumlah_orang"
           value="<?php echo $data['jumlah_orang']; ?>"
           min="1" required>
    <br><br>

    <button type="submit">Simpan Perubahan</button>

</form>

</body>
</html>
