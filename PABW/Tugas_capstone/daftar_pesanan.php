
<?php
include "koneksi.php";

$query = mysqli_query($conn, "
    SELECT pemesanan.*, paket_wisata.nama_paket
    FROM pemesanan
    JOIN paket_wisata
    ON pemesanan.id_paket = paket_wisata.id_paket
");

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pemesanan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f5f5;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background: #333;
            color: white;
        }

        .edit {
            color: blue;
            text-decoration: none;
        }

        .hapus {
            color: red;
            text-decoration: none;
        }
    </style>
</head>

<body>

<h2>Daftar Pemesanan Wisata</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>No HP</th>
        <th>Paket Wisata</th>
        <th>Tanggal Wisata</th>
        <th>Jumlah Orang</th>
        <th>Total Harga</th>
        <th>Aksi</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($query)) { ?>

    <tr>
        <td><?php echo $data['id_pemesanan']; ?></td>

        <td>
            <?php echo htmlspecialchars($data['nama_pemesan']); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($data['no_hp']); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($data['nama_paket']); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($data['tanggal_wisata']); ?>
        </td>

        <td>
            <?php echo $data['jumlah_orang']; ?>
        </td>

        <td>
            Rp<?php echo number_format($data['total_harga'], 0, ',', '.'); ?>
        </td>

        <td>
            <a class="edit"
               href="edit_pesanan.php?id=<?php echo $data['id_pemesanan']; ?>">
               Edit
            </a>

            |

            <a class="hapus"
               href="hapus_pesanan.php?id=<?php echo $data['id_pemesanan']; ?>"
               onclick="return confirm('Yakin ingin menghapus pesanan ini?')">
               Hapus
            </a>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>
