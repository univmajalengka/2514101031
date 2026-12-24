
CREATE DATABASE explore_indonesia;

USE explore_indonesia;

CREATE TABLE paket_wisata (
    id_paket INT AUTO_INCREMENT PRIMARY KEY,
    nama_paket VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(12,2) NOT NULL,
    gambar VARCHAR(255),
    link_video VARCHAR(255)
);

CREATE TABLE pemesanan (
    id_pemesanan INT AUTO_INCREMENT PRIMARY KEY,
    nama_pemesan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    id_paket INT NOT NULL,
    tanggal_wisata DATE NOT NULL,
    jumlah_orang INT NOT NULL,
    total_harga DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (id_paket)
        REFERENCES paket_wisata(id_paket)
);
