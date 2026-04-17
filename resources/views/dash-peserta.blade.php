<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Razaka Academy - Beranda</title>
  <link href="https://fonts.googleapis.com/css2?family=Segoe+UI&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      margin: 0;
      background-color: #ffffff;
      color: #1E3557;
    }

    .navbar {
      background-color: #1E3557;
      color: white;
      padding: 16px 32px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar a {
      color: white;
      margin-right: 24px;
      text-decoration: none;
      font-weight: 500;
    }

    .navbar-left, .navbar-right {
      display: flex;
      align-items: center;
    }

    .navbar-right img {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      margin-left: 8px;
    }

    .navbar-right span {
      font-size: 16px;
      cursor: pointer;
    }

    .hero {
      display: flex;
      align-items: center;
      justify-content: space-around;
      padding: 40px 24px;
    }

    .hero img {
      max-width: 250px;
    }

    .hero-text {
      max-width: 400px;
    }

    .hero-text h1 {
      font-size: 28px;
    }

    .menu-cpns-section {
    padding: 24px;
    }

    .menu-cpns-section h2 {
    font-size: 20px;
    margin-bottom: 16px;
    color: #1E3557;
    }

    .menu-cpns-box {
    display: flex;
    justify-content: center;
    gap: 32px;
    border: 1px solid #dcdcdc;
    border-radius: 12px;
    padding: 24px;
    flex-wrap: wrap;
    }

    .menu-cpns-item {
    text-align: center;
    background-color: #E6EEFB;
    padding: 12px;
    border-radius: 12px;
    width: 160px;
    transition: all 0.3s ease;
    }

    .menu-cpns-item img {
    width: 48px;
    margin-bottom: 8px;
    }

    .menu-cpns-item p {
    font-size: 13px;
    color: #1E3557;
    font-weight: 500;
    margin: 0;
    }

    .menu-section, .rekomendasi-section {
      padding: 24px;
    }

    .menu-section h2, .rekomendasi-section h2 {
      margin-bottom: 16px;
    }

    .menu-box, .rekomendasi-boxes {
      display: flex;
      gap: 16px;
      flex-wrap: wrap;
    }

    .menu-item, .rekom-card {
      background: #F1F1F1;
      border-radius: 10px;
      padding: 16px;
      text-align: center;
      flex: 1 1 150px;
      min-width: 160px;
    }

    .rekom-card {
      background-color: white;
      border: 1px solid #ccc;
    }

    .rekom-card img {
      max-width: 50px;
      margin-bottom: 8px;
    }

    .rekom-card h4 {
      font-size: 14px;
      margin-bottom: 4px;
    }

    .rekom-card p {
      font-size: 13px;
      margin-bottom: 8px;
    }

    .btn-rekom {
      background-color: #F68700;
      color: white;
      padding: 6px 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 13px;
    }

    footer {
      background-color: #1E3557;
      color: white;
      padding: 32px;
      margin-top: 48px;
    }

    .footer-content {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
    }

    footer h4 {
      margin-bottom: 12px;
    }

    footer p, footer a {
      margin: 4px 0;
      font-size: 14px;
      color: white;
      text-decoration: none;
    }

    .copyright {
      text-align: center;
      margin-top: 24px;
      font-size: 12px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <div class="navbar">
    <!-- <div class="navbar-left">
      <a href="#">Beranda</a>
      <a href="#">Keunggulan</a>
      <a href="#">Testimoni</a>
      <a href="#">Daftar Bimbel</a>
      <a href="#">FAQ</a>
    </div> -->
    <div class="navbar-right">
      <img src="profile.jpg" alt="Foto Profil">
      <span onclick="window.location.href='/akun-peserta'">{{ Auth::user()->nama }}</span>
    </div>
  </div>

  <!-- Hero Section -->
  <div class="hero">
    <img src="img/Group-120.png" alt="Ilustrasi">
    <div class="hero-text">
      <h1>Serunya Belajar bersama Razaka Academy</h1>
    </div>
  </div>

  <!-- Menu Belajar CPNS -->
    <section class="menu-cpns-section">
    <h2>Menu Belajar CPNS</h2>
    <div class="menu-cpns-box">
    @forelse ($materi as $item)
        <a href="{{ route('materi.show', $item->id) }}" style="text-decoration: none; color: inherit;">
            <div class="menu-cpns-item">
                <img src="{{ asset('img/materi.png') }}" alt="Materi">
                <p>{{ $item->judul_materi }}</p>
            </div>
        </a>
    @empty
        <p>Tidak ada materi tersedia.</p>
    @endforelse
</div>
    </section>


  <!-- Rekomendasi Try Out -->
  <!-- Rekomendasi Try Out -->
<div class="rekomendasi-section">
  <h2>Try Out Untukmu</h2>
  <div class="rekomendasi-boxes">
    @forelse ($tryoutList as $tryout)
    <div class="rekom-card">
      <img src="{{ asset('img/to.png') }}" alt="Icon TO" />
      <h4>{{ $tryout->nama }}</h4>
      <p>{{ $tryout->deskripsi }}</p>
      <a href="{{ route('tryout.mulai', ['id' => $tryout->id]) }}">
  <button class="btn-rekom">Selengkapnya</button>
</a> <!-- Belum aktif -->
    </div>
    @empty
    <p>Belum ada tryout tersedia.</p>
    @endforelse
  </div>
</div>


      <!-- Tambahkan kartu lainnya sesuai kebutuhan -->
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="footer-content">
      <div>
        <img src="logo.png" alt="Razaka Logo" style="width: 60px;"><br>
        <strong>Razaka Academy</strong>
        <p>razakaacademy@gmail.com</p>
        <p>Jl. Hibah Ibrahim, Rw. Sari, Kec. Kota Baru, Kota Jambi, Jambi 36361</p>
        <p>+62 8123-456-789</p>
        <p>Temukan kami</p>
      </div>
      <div>
        <h4>Layanan</h4>
        <p>Bimbel CPNS</p>
        <p>Bimbel PPPK</p>
        <p>Bimbel POLRI</p>
      </div>
      <div>
        <h4>Halaman</h4>
        <p>Kebijakan Privasi</p>
        <p>Syarat dan Ketentuan</p>
        <p>Testimoni</p>
      </div>
    </div>
    <div class="copyright">
      &copy; Copyright 2025, All Reserved by Razaka Academy
    </div>
  </footer>

</body>
</html>
