<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pengaturan Akun</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Segoe+UI:400,700&display=swap" />
  <style>
    :root {
      --primary: #1E3557;
      --accent: #F68700;
      --light: #f5f5f5;
      --border: #ccc;
    }
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: #fff;
      color: #1E3557;
    }
    header {
      background: var(--primary);
      color: white;
      padding: 16px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header nav a {
      margin: 0 16px;
      text-decoration: none;
      color: white;
      font-weight: 500;
    }
    .user-profile {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .user-profile img {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      object-fit: cover;
    }
    main {
      padding: 40px;
    }
    h1 {
      font-size: 28px;
      margin-bottom: 8px;
    }
    .container {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
    }
    .sidebar {
      flex: 1;
      max-width: 280px;
      background: white;
      border: 1px solid #eee;
      border-radius: 12px;
      padding: 20px;
    }
    .sidebar img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 10px;
    }
    .sidebar h3 {
      font-size: 16px;
      margin: 0;
    }
    .sidebar p {
      font-size: 13px;
      color: #666;
      margin-bottom: 20px;
    }
    .sidebar button,
    .sidebar .menu-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px;
      background: none;
      border: none;
      font-size: 14px;
      color: #1E3557;
      cursor: pointer;
      width: 100%;
      text-align: left;
    }
    .sidebar .logout {
      background: #d32f2f;
      color: white;
      border-radius: 6px;
      margin-top: 20px;
    }

    .content {
      flex: 2;
      display: flex;
      flex-direction: column;
      gap: 40px;
    }

    .card {
      background: white;
      border: 1px solid #eee;
      border-radius: 12px;
      padding: 24px;
    }

    .card h3 {
      font-size: 18px;
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .form-group {
      margin-bottom: 16px;
    }

    .form-group label {
      display: block;
      font-size: 14px;
      margin-bottom: 6px;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid var(--border);
    }

    .btn-save {
      background: var(--accent);
      color: white;
      border: none;
      padding: 10px 16px;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 12px;
    }

    footer {
      background: var(--primary);
      color: white;
      padding: 40px;
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      margin-top: 60px;
    }

    .footer-section {
      flex: 1;
      min-width: 200px;
    }

    .footer-section h4 {
      font-size: 16px;
      margin-bottom: 10px;
    }

    .footer-section p,
    .footer-section a {
      font-size: 14px;
      color: white;
      text-decoration: none;
    }

    .footer-bottom {
      text-align: center;
      color: #ccc;
      font-size: 13px;
      margin-top: 20px;
      width: 100%;
    }
  </style>
</head>
<body>

<header>
  <nav>
    <a href="dash-akun.html#hero">Beranda</a>
        <a href="dash-akun.html#keunggulan">Keunggulan</a>
        <a href="dash-akun.html#testimoni">Testimoni</a>
        <a href="dash-akun.html#bimbel">Daftar Bimbel</a>
        <a href="dash-akun.html#faq">FAQ</a>
  </nav>
  <div class="user-profile">
    <img src="img/download.jpeg" alt="Foto Profil" />
    <span>{{ Auth::user()->nama }}</span>
  </div>
</header>

<main>
  <h1>Pengaturan Akun</h1>
  <p>Berisi informasi akun, profil, dan ubah password</p>

  <div class="container">
    <aside class="sidebar">
      {{-- <img src="" alt="Berliana Ramadhani"> --}}
      <h3>{{ Auth::user()->nama }}</h3>
      <p>{{ Auth::user()->email }}</p>
      <button class="menu-item" onclick="location.href='riwayat-tryout.html'">📊 Riwayat Try Out</button>
      <button class="menu-item" onclick="location.href='riwayat-transaksi.html'">💳 Riwayat Transaksi</button>
      <a href="{{ route('qrcode.absensi', Auth::user()->id) }}" class="menu-item">📝 Absen Peserta</a>
      <button class="logout">LOG OUT 🔚</button>
    </aside>

    <div class="content">
      <div class="card">
        <h3>👤 Profil</h3>
        <!-- FORM PROFIL -->
        <form action="{{ route('akun.update.profil') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ Auth::user()->nama }}" required />
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="text" value="{{ Auth::user()->email }}" disabled />
        </div>

        <div class="form-group">
            <label>Telepon</label>
            <input type="text" name="telepon" value="{{ Auth::user()->telepon }}" required />
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="Laki-laki" {{ Auth::user()->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ Auth::user()->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <button type="submit" class="btn-save">Simpan Perubahan Profil</button>
        </form>
        
        <div class="card">
        <h3>🔒 Ubah Password</h3>
        <form action="{{ route('akun.update.password') }}" method="POST">
  @csrf
  <div class="form-group">
    <label>Password Sekarang</label>
    <input type="password" name="password_lama" placeholder="Masukkan Password Sekarang" required />
  </div>
  <div class="form-group">
    <label>Password Baru</label>
    <input type="password" name="password_baru" placeholder="Masukkan Password Baru" required />
  </div>
  <div class="form-group">
    <label>Konfirmasi Password Baru</label>
    <input type="password" name="password_baru_confirmation" placeholder="Konfirmasi Password Baru" required />
  </div>
  <button type="submit" class="btn-save">Simpan Perubahan Password</button>
</form>
      </div>

  </div>
</main>

<footer>
  <div class="footer-section">
    <h3>Razaka Academy</h3>
    <p>razakaacademy@gmail.com</p>
    <p>Jl. Hibah Ibrahim, Kota Jambi</p>
    <p>+62 8123-456-789</p>
    <p>Temukan kami</p>
    <p>📷 Instagram | 🐦 Twitter | ✖ X</p>
  </div>

  <div class="footer-section">
    <h4>Layanan</h4>
    <a href="#">Bimbel CPNS</a>
    <a href="#">Bimbel PPPK</a>
    <a href="#">Bimbel POLRI</a>
  </div>

  <div class="footer-section">
    <h4>Halaman</h4>
    <a href="#">Kebijakan Privasi</a>
    <a href="#">Syarat dan Ketentuan</a>
    <a href="#">Testimoni</a>
  </div>

  <div class="footer-bottom">
    &copy; Copyright 2025, All Reserved by Razaka Academy
  </div>
</footer>

</body>
</html>
