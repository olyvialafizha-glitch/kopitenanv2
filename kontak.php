<!DOCTYPE .php>
<.php lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak dan Lokasi | Kopi Tenan</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display&family=Pacifico&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body data-halaman="kontak">

  <header class="atas">
    <div class="atas-isi">
      <a href="index.php" class="logo">Kopi Tenan</a>
      <nav>
        <a href="index.php">Beranda</a>
        <a href="menu.php">Menu</a>
        <a href="tentang.php">Tentang</a>
        <a href="kontak.php" class="aktif">Kontak</a>
        <a href="status.php">Cek Pesanan</a>
        <a href="keranjang.php">Keranjang (<span id="jml-keranjang">0</span>)</a>
      </nav>
    </div>
  </header>

  <main>
    <h1>Kontak dan Lokasi</h1>

    <div class="dua-kolom">
      <div class="panel">
        <h2>Datang langsung</h2>
        <ul class="info-daftar">
          <li><span class="info-label">Jam buka</span><span id="kontak-jam"></span></li>
          <li><span class="info-label">Alamat</span><span id="kontak-alamat"></span></li>
        </ul>
        <a class="tombol" id="tautan-peta" href="#" target="_blank" rel="noopener">Buka di Google Maps</a>
      </div>
      <div class="panel">
        <h2>Hubungi kami</h2>
        <p>Mau tanya menu, pesan tempat untuk rombongan, atau pesanan yang belum ada kabar? Kirim pesan saja.</p>
        <p>
          <a class="tombol" id="tautan-wa" href="#" target="_blank" rel="noopener">WhatsApp</a>
        </p>
      </div>
    </div>
  </main>

  <footer class="bawah">
    <div class="bawah-isi">
      <span>&copy; 2026 Kopi Tenan</span>
      <span>Ada pertanyaan? Lihat halaman <a href="kontak.php">kontak</a>.</span>
    </div>
  </footer>

  <script src="js/data.js"></script>
  <script src="js/umum.js"></script>
  <script src="js/pelanggan.js"></script>
</body>
</.php>
