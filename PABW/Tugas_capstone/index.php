<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Malioboro</title>

    <!-- Menghubungkan HTML dengan CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- ================= NAVBAR ================= -->

    <nav>

        <div class="logo">
            Explore<span>Indonesia</span>
        </div>

        <ul class="menu">

            <li>
                <a href="#home">Home</a>
            </li>

            <li>
                <a href="#galeri">Galeri</a>
            </li>

            <li>
                <a href="#video">Video</a>
            </li>

            <li>
                <a href="#paket">Paket Wisata</a>
            </li>

            <li>
                <a href="#kontak">Kontak</a>
            </li>

        </ul>

    </nav>


    <!-- ================= HERO ================= -->

    <section class="hero" id="home">

        <div class="hero-content">

            <h1>
                Jelajahi Malioboro
                <span>Yogyakarta</span>
            </h1>

            <p>
                Temukan destinasi wisata terbaik dan
                ciptakan pengalaman liburan yang tak terlupakan.
            </p>

            <a href="#paket" class="btn">
                Lihat Paket Wisata
            </a>

        </div>

    </section>


    <!-- ================= GALERI ================= -->

    <section id="galeri">

        <div class="section-title">

            <h2>Galeri Kegiatan Wisata</h2>

            <p>
                Nikmati berbagai aktivitas menarik
                selama perjalanan Malioboro.
            </p>

        </div>


        <div class="gallery">

            <div class="gallery-item">

                <img
                    src="asset/jogja malioboro.jpg"
                    alt="malioboro">

            </div>


            <div class="gallery-item">

                <img
                    src="asset/Malioboro 1.jpeg"
                    alt="malioboro">

            </div>


            <div class="gallery-item">

                <img
                    src="asset/Malioboro 2.jpeg"
                    alt="jalan malioboro">

            </div>


            <div class="gallery-item">

                <img
                    src="asset/Malioboro 3.jpeg"
                    alt="jalan">

            </div>


            <div class="gallery-item">

                <img
                    src="asset/Malioboro 4.jpeg"
                    alt="jalan malioboro">

            </div>


            <div class="gallery-item">

                <img
                    src="asset/Malioboro 5.jpeg"
                    alt="jalan malioboro">

            </div>

        </div>

    </section>


    <!-- ================= VIDEO ================= -->

    <section class="video-section" id="video">

        <div class="section-title">

            <h2>Video Promosi Wisata</h2>

            <p>
                Saksikan keindahan destinasi wisata
                melalui video berikut.
            </p>

        </div>


        <div class="video-container">

            <iframe
                src="asset/vid malioboro.mp4"
                title="Video Promosi Wisata"
                allowfullscreen>
            </iframe>

        </div>


    

    </section>


    <!-- ================= PAKET WISATA ================= -->


<section id="paket">

    <div class="section-title">
        <h2>Paket Wisata</h2>
        <p>
            Pilih paket wisata sesuai kebutuhan
            dan nikmati perjalanan terbaik bersama kami.
        </p>
    </div>

    <div class="packages">

        <?php

        include "koneksi.php";

        $query = mysqli_query(
            $conn,
            "SELECT * FROM paket_wisata"
        );

        while ($paket = mysqli_fetch_assoc($query)) {

        ?>

        <div class="package-card">

            <img
                src="<?php echo htmlspecialchars($paket['gambar']); ?>"
                alt="Paket Wisata">

            <div class="package-content">

                <h3>
                    <?php echo htmlspecialchars($paket['nama_paket']); ?>
                </h3>

                <p>
                    <?php echo htmlspecialchars($paket['deskripsi']); ?>
                </p>

                <div class="price">
                    Rp<?php echo number_format($paket['harga'], 0, ',', '.'); ?>
                </div>

                <a href="pesan.php?id=<?php echo $paket['id_paket']; ?>"
                   class="btn">
                    Pesan Sekarang
                </a>

            </div>

        </div>

        <?php } ?>

    </div>

</section>


    <!-- ================= KEUNGGULAN ================= -->

    <section class="features">

        <div class="section-title">

            <h2>Kenapa Memilih Kami?</h2>

            <p>
                Kami memberikan pengalaman wisata terbaik
                untuk setiap pelanggan.
            </p>

        </div>


        <div class="feature-container">

            <div class="feature">

                <div class="icon">🌴</div>

                <h3>Destinasi Terbaik</h3>

                <p>
                    Kami menyediakan berbagai destinasi
                    wisata menarik dan populer.
                </p>

            </div>


            <div class="feature">

                <div class="icon">💰</div>

                <h3>Harga Terjangkau</h3>

                <p>
                    Paket wisata dengan harga terjangkau
                    dan sesuai dengan fasilitas.
                </p>

            </div>


            <div class="feature">

                <div class="icon">⭐</div>

                <h3>Pelayanan Terbaik</h3>

                <p>
                    Tim kami siap memberikan pelayanan
                    terbaik selama perjalanan.
                </p>

            </div>

        </div>

    </section>


    <!-- ================= KONTAK ================= -->

    <section class="contact" id="kontak">

        <div class="section-title">

            <h2>Hubungi Kami</h2>

            <p>
                Tertarik dengan paket wisata kami?
                Hubungi kami sekarang.
            </p>

        </div>


        <div class="contact-box">

            <p>
                📍 Alamat:
                Jl. Cibasale No. 10
            </p>

            <p>
                📞 Telepon:
                088218133909
            </p>

            <p>
                📧 Email:
                info@exploremajalengka.com
            </p>

            <br>

            <a
                href="https://wa.me/6288218133909"
                target="_blank"
                class="btn">

                Hubungi via WhatsApp

            </a>

        </div>

    </section>


    <!-- ================= FOOTER ================= -->

    <footer>

        <p>
            &copy; 2026 ExploreIndonesia.
            All Rights Reserved.
        </p>

        <p>
            Website Promosi Tempat Wisata
        </p>

    </footer>

</body>
</html>

