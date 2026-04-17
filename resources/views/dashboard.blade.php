<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Razaka Academy</title>
  <style>
    :root {
      --primary-color: #1E3557;
      --accent-color: #F68700;
      --bg-light: #f9f9f9;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      background-color: white;
      color: var(--primary-color);
    }

    a {
      text-decoration: none;
    }

    nav {
      background-color: var(--primary-color);
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 16px 32px;
      flex-wrap: wrap;
    }

    nav .menu {
      display: flex;
      gap: 24px;
      flex-wrap: wrap;
    }

    nav .menu a {
      color: white;
      font-weight: 500;
    }

    nav .actions button {
      margin-left: 12px;
      padding: 8px 20px;
      border: none;
      border-radius: 20px;
      font-weight: bold;
      cursor: pointer;
    }

    .btn-daftar {
      background-color: white;
      color: var(--primary-color);
    }

    .btn-masuk {
      background-color: var(--accent-color);
      color: white;
    }

    .hero {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 60px 32px;
      flex-wrap: wrap;
    }

    .hero-text {
      max-width: 550px;
    }

    .hero-text h1 {
      font-size: 32px;
      margin-bottom: 16px;
    }

    .hero-text p {
      font-size: 16px;
      margin-bottom: 24px;
      color: #333;
    }

    .hero-text .cta {
      background-color: var(--accent-color);
      color: white;
      padding: 12px 24px;
      border: none;
      border-radius: 6px;
      font-weight: bold;
    }

    .hero-image img {
      max-width: 350px;
      height: auto;
    }

    .social-section {
      background-color: var(--bg-light);
      text-align: center;
      padding: 32px 16px;
      border-radius: 16px;
      margin: 40px auto;
      max-width: 900px;
    }

    .social-icons {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
      margin-top: 24px;
    }

    .social-icons div {
      text-align: center;
      margin: 12px;
    }

    .section-info {
      text-align: center;
      padding: 40px 20px;
    }

    .section-info h2 {
      font-size: 24px;
    }

    .section-info .highlight {
      color: var(--accent-color);
    }

    .section-info p {
      color: #444;
      font-size: 16px;
    }

    .features {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
      margin: 40px 0;
      text-align: center;
      padding: 0 20px;
    }

    .features .feature {
      max-width: 180px;
      margin: 16px;
    }

    .features .feature img {
      width: 50px;
      height: 50px;
    }

    .testimoni-header {
      text-align: center;
      margin: 40px 0 20px;
    }

    .testimoni-header span {
      color: var(--accent-color);
      font-weight: bold;
    }

    .testimoni-cards {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 24px;
      padding: 0 16px;
    }

    .testimoni-card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      max-width: 300px;
      padding: 20px;
    }

    .testimoni-card img {
      width: 50px;
      border-radius: 50%;
      margin-bottom: 12px;
    }

    .testimoni-card h4 {
      margin: 0;
    }

    .paket-section {
      background-color: var(--primary-color);
      color: white;
      text-align: center;
      padding: 40px 20px;
    }

    .paket-section h2 {
      margin-bottom: 20px;
    }

    .paket-cards {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 24px;
      margin-top: 20px;
    }

    .paket-card {
      background-color: white;
      color: var(--primary-color);
      border-radius: 12px;
      padding: 20px;
      width: 260px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      text-align: left;
    }

    .paket-card h3 {
      margin-top: 0;
    }

    .paket-card .price {
      font-size: 20px;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .paket-card button {
      background-color: var(--accent-color);
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 6px;
      margin-top: 12px;
      cursor: pointer;
    }

    .tryout-section {
      padding: 40px 20px;
      text-align: center;
    }

    .tryout-section h3 {
      margin-bottom: 10px;
    }

    .tryout-cards {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 24px;
      margin-top: 24px;
    }

    .tryout-card {
      background-color: #f3f3f3;
      padding: 20px;
      width: 260px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      text-align: left;
    }

    .tryout-card button {
      background-color: var(--accent-color);
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 6px;
      margin-top: 12px;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <nav>
    <div class="menu">
      <a href="#hero">Beranda</a>
      <a href="#keunggulan">Keunggulan</a>
      <a href="#testimoni">Testimoni</a>
      <a href="#bimbel">Daftar Bimbel</a>
      <a href="#faq">FAQ</a>
    </div>
    <div class="actions">
      <button class="btn-daftar" onclick="location.href='/register'">Daftar</button>
      <button class="btn-masuk" onclick="location.href='/login'">Masuk</button>
    </div>
  </nav>

  <section class="hero">
    <div class="hero-text">
      <h1>Jadikan Belajarmu Lebih Seru Bersama Razaka Academy</h1>
      <p>jangan sampai kehilangan kesempatan lulus seleksi CPNS, P3K dan POLRI! Wujudkan impianmu lulus seleksi di Tahun ini!</p>
      <a href="/register" class="cta">Ayo daftarkan Dirimu</a>
    </div>
    <div class="hero-image">
      <img src="img/Group-121.png" alt="Ilustrasi Siswa Razaka">
    </div>
  </section>

  <section class="social-section">
    <div class="social-icons">
      <div>
        <img src="img/siswa.png" alt="Icon User" width="40">
        <div>120 Siswa</div>
      </div>
      <div>
        <img src="img/ig.png" alt="Instagram" width="40">
        <div>@razaka.academy</div>
      </div>
      <div>
        <img src="img/youtube.png" alt="YouTube" width="40">
        <div>@razaka.academy</div>
      </div>
      <div>
        <img src="img/tiktok.png" alt="TikTok" width="40">
        <div>@razaka.academy</div>
      </div>
    </div>
  </section>

  <section id="keunggulan" class="section-info">
    <h2>Bersama <span class="highlight">Razaka Academy</span><br>bikin Belajarmu makin Seru!</h2>
    <p>Temukan Pengalaman Belajar yang Intens dan Inspiratif dengan Razaka Academy</p>
  </section>

  <div class="features">
    <div class="feature">
      <img src="img/bukuu.png" alt="Fitur 1">
      <p>Kisi-Kisi Ter-update</p>
    </div>
    <div class="feature">
      <img src="img/icon.png" alt="Fitur 2">
      <p>Evaluasi Detail</p>
    </div>
    <div class="feature">
      <img src="img/iconn.PNG" alt="Fitur 3">
      <p>Try Out</p>
    </div>
    <div class="feature">
      <img src="img/buku.png" alt="Fitur 4">
      <p>Belajar Fleksibel</p>
    </div>
  </div>

  <section id="testimoni"></section>
  <div class="testimoni-header">
    <h3>Lihat Testimoni <br><span>Razaka Academy</span></h3>
  </div>
  <div class="testimoni-cards">
    <div class="testimoni-card">
      <img src="img/avatar-3.webp" alt="Avatar">
      <h4>Berlinda Rahmawati</h4>
      <p>⭐⭐⭐⭐⭐</p>
      <p>Pilih paket yang sesuai untuk membantumu persiapan seleksi kamu!</p>
    </div>
    <div class="testimoni-card">
      <img src="img/avatar-3.webp" alt="Avatar">
      <h4>Subhan Fauzi</h4>
      <p>⭐⭐⭐⭐⭐</p>
      <p>Belajar makin intens dan fokus. Materinya juga update terus!</p>
    </div>
  </div>
  </section>

  <section id="bimbel">
  <div class="paket-section">
    <h2>Paket Bimbel</h2>
    <p>Pilih paket yang paling sesuai untuk mendukung persiapan seleksimu</p>
    <div class="paket-cards">
      <div class="paket-card">
        <h3>PAKET BIMBEL</h3>
        <div class="price">Rp. 150.000</div>
        <p>Materi lengkap & latihan soal. Akses fleksibel.</p>
        <button>Daftar Sekarang</button>
      </div>
      <div class="paket-card">
        <h3>PAKET BIMBEL</h3>
        <div class="price">Rp. 150.000</div>
        <p>Pendampingan belajar dan pembahasan soal intensif.</p>
        <button>Daftar Sekarang</button>
      </div>
      <div class="paket-card">
        <h3>PAKET BIMBEL</h3>
        <div class="price">Rp. 150.000</div>
        <p>Akses ke tryout, pembahasan, dan grup diskusi.</p>
        <button>Daftar Sekarang</button>
      </div>
    </div>
    </section>
  </div>

  <div class="tryout-section">
    <h3>Single Try Out Online Berbayar</h3>
    <p>Pilih try out yang paling sesuai untuk mendukung persiapan seleksi kamu!</p>
    <div class="tryout-cards">
      <div class="tryout-card">
        <h4>PAKET TRY OUT</h4>
        <p>SELEKSI PPPK NON GURU</p>
        <button>Try Out Sekarang</button>
      </div>
      <div class="tryout-card">
        <h4>PAKET TRY OUT</h4>
        <p>SELEKSI PPPK TENAGA KESEHATAN</p>
        <button>Try Out Sekarang</button>
      </div>
      <div class="tryout-card">
        <h4>PAKET TRY OUT</h4>
        <p>SELEKSI PPPK GURU</p>
        <button>Try Out Sekarang</button>
      </div>
    </div>
  </div>

  <section id="faq">
  <div class="faq-section" style="padding: 60px 20px; text-align: center;">
    <h2>Frequently Asked Question<br><span style="color: var(--accent-color);">(FAQ)</span></h2>
    <div style="max-width: 600px; margin: 40px auto; text-align: left;">
      <div style="margin-bottom: 20px; display: flex; justify-content: space-between; border-bottom: 1px solid #ddd; padding-bottom: 10px;">
        <span>Bagaimana cara daftar Razaka Academy?</span>
        <span>❓</span>
      </div>
      <div style="margin-bottom: 20px; display: flex; justify-content: space-between; border-bottom: 1px solid #ddd; padding-bottom: 10px;">
        <span>Paket belajarnya bisa untuk freshgraduate gak ya?</span>
        <span>❓</span>
      </div>
      <div style="margin-bottom: 20px; display: flex; justify-content: space-between; border-bottom: 1px solid #ddd; padding-bottom: 10px;">
        <span>Bagaimana solusinya jika saya lupa password?</span>
        <span>❓</span>
      </div>
      <div style="margin-bottom: 20px; display: flex; justify-content: space-between; border-bottom: 1px solid #ddd; padding-bottom: 10px;">
        <span>Berapa lama masa berlaku paket yang saya beli?</span>
        <span>❓</span>
      </div>
      <div style="margin-bottom: 20px; display: flex; justify-content: space-between; border-bottom: 1px solid #ddd; padding-bottom: 10px;">
        <span>Apakah materinya akan dishare kembali bagi peserta yang berhalangan hadir?</span>
        <span>❓</span>
      </div>
    </div>
  </div>
  </section>

  <div class="lokasi-section" style="text-align: center; padding: 40px 20px;">
    <h2>Lokasi Bimbingan Belajar<br><span style="color: var(--accent-color);">Razaka Academy</span></h2>
    <div style="margin-top: 20px;">
      <img src="MAP_IMAGE_URL" alt="Lokasi Razaka Academy" style="width: 90%; max-width: 800px; border-radius: 12px;">
    </div>
  </div>

  <footer style="background-color: var(--primary-color); color: white; padding: 40px 20px;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; max-width: 1000px; margin: auto;">
      <div style="flex: 1 1 250px; margin-bottom: 20px;">
        <h3>Razaka Academy</h3>
        <p>razakaacademy@gmail.com</p>
        <p>Jl. Cenderawasih No. 45, Surakarta</p>
        <p>0822-2665-9939</p>
        <p>Instagram | TikTok</p>
      </div>
      <div style="flex: 1 1 150px; margin-bottom: 20px;">
        <h4>Layanan</h4>
        <p>Bimbel CPNS</p>
        <p>Bimbel PPPK</p>
        <p>Try Out Online</p>
      </div>
      <div style="flex: 1 1 150px; margin-bottom: 20px;">
        <h4>Halaman</h4>
        <p>Keunggulan</p>
        <p>Testimoni</p>
        <p>Daftar Bimbel</p>
      </div>
    </div>
    <div style="text-align: center; border-top: 1px solid #ffffff33; padding-top: 20px; margin-top: 20px;">
      <p style="font-size: 14px;">&copy; 2025 Razaka Academy. All rights reserved.</p>
    </div>
  </footer>
  
</body>
</html>