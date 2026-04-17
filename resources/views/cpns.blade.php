<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Paket Bimbel CPNS</title>
  <style>
    :root {
      --primary: #1E3557;
      --accent: #F68700;
    }

    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: white;
      color: var(--text-dark);
    }

    header {
      background-color: var(--primary);
      padding: 16px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      color: white;
    }

    nav a {
      color: white;
      margin: 0 16px;
      text-decoration: none;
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
      display: flex;
      flex-wrap: wrap;
      padding: 60px 40px;
      gap: 40px;
    }

    .left-content {
      flex: 2;
      min-width: 300px;
    }

    .left-content h1 {
      font-size: 26px;
      margin-bottom: 10px;
    }

    .left-content p {
      margin-bottom: 20px;
      color: #444;
    }

    .left-content h3 {
      margin: 30px 0 10px;
      font-size: 18px;
    }

    .left-content ul {
      list-style: none;
      padding-left: 0;
      color: #444;
    }

    .left-content ul li {
      margin-bottom: 12px;
      position: relative;
      padding-left: 24px;
    }

    .left-content ul li::before {
      content: "📝";
      position: absolute;
      left: 0;
    }

    .action-buttons {
      margin-top: 30px;
    }

    .action-buttons button, .action-buttons a {
      padding: 12px 20px;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      cursor: pointer;
      margin-right: 12px;
      font-weight: bold;
      text-decoration: none;
    }

    .btn-outline {
      background-color: transparent;
      color: var(--primary);
      border: 2px solid var(--primary);
    }

    .btn-filled {
      background-color: var(--accent);
      color: white;
    }

    .right-card {
      flex: 1;
      background-color: white;
      border-radius: 16px;
      box-shadow: 0 0 12px rgba(0,0,0,0.05);
      overflow: hidden;
      max-width: 320px;
    }

    .right-card img {
      width: 100%;
      height: auto;
    }

    .right-card .content {
      padding: 20px;
    }

    .right-card .content h4 {
      font-size: 16px;
      margin-bottom: 10px;
    }

    .right-card .content .price {
      font-size: 20px;
      font-weight: bold;
      color: var(--text-dark);
    }

    footer {
      background-color: var(--primary);
      color: white;
      padding: 40px;
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
    }

    footer .footer-section {
      flex: 1;
      min-width: 220px;
    }

    footer .footer-section h4 {
      margin-bottom: 12px;
      font-size: 16px;
    }

    footer .footer-section p,
    footer .footer-section a {
      font-size: 14px;
      color: white;
      text-decoration: none;
      margin-bottom: 8px;
      display: block;
    }

    footer .logo {
      font-size: 20px;
      font-weight: bold;
    }

    .footer-bottom {
      text-align: center;
      font-size: 13px;
      margin-top: 30px;
      color: #ccc;
      width: 100%;
    }

    @media (max-width: 768px) {
      header, main, footer {
        padding: 20px;
      }

      main {
        flex-direction: column;
      }

      .right-card {
        margin: auto;
      }
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #fff;
    }

    .btn-filled {
      background-color: var(--accent);
      color: white;
      padding: 12px 24px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
    }

    /* Popup styles */
    .popup-overlay {
    display: none;
    position: fixed;
    z-index: 999;
    left: 0;
    top: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.4);
    overflow-y: auto; /* tambahkan agar popup bisa discroll */
    padding: 40px 16px; /* beri ruang untuk padding */
    box-sizing: border-box;
    }

    .popup {
    background: white;
    border-radius: 20px;
    max-width: 420px;
    margin: auto;
    padding: 32px;
    position: relative;
    max-height: 100%; /* batasi tinggi maksimal */
    overflow-y: auto;  /* scroll dalam popup */
    box-sizing: border-box;
    }

    .popup h2 {
      text-align: center;
      color: var(--primary);
      margin-bottom: 10px;
    }

    .popup p.desc {
      text-align: center;
      color: #555;
      font-weight: 500;
      margin-bottom: 20px;
    }

    .form-group {
      display: flex;
      align-items: center;
      border: 1px solid var(--primary);
      border-radius: 12px;
      padding: 8px 12px;
      margin-bottom: 15px;
    }

    .form-group input, .form-group select {
      border: none;
      outline: none;
      width: 100%;
      font-size: 16px;
      padding-left: 10px;
      background: none;
    }

    .form-group i {
      color: white;
      background: var(--primary);
      padding: 10px;
      border-radius: 10px;
    }

    .label {
      font-weight: bold;
      margin-top: 10px;
      margin-bottom: 5px;
      display: block;
    }

    .rekening {
      text-align: center;
      font-size: 18px;
      margin: 10px 0;
      font-weight: bold;
      color: var(--primary);
    }

    .rekening-number {
      text-align: center;
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 15px;
      color: #0a0a0a;
    }

    .total-harga {
      display: flex;
      justify-content: space-between;
      font-size: 18px;
      margin-top: 20px;
      font-weight: 600;
    }

    .btn-confirm {
      width: 100%;
      background-color: var(--primary);
      color: white;
      padding: 14px;
      border-radius: 30px;
      font-size: 16px;
      font-weight: bold;
      border: none;
      margin-top: 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
      cursor: pointer;
    }

    .close-btn {
      position: absolute;
      top: 12px;
      right: 12px;
      font-size: 18px;
      cursor: pointer;
      background: none;
      border: none;
    }

    .popup-overlay.active {
      display: block;
    }
  </style>
</head>
<body>

  <!-- Header / Navbar -->
  <header>
    <div class="nav-links">
      <nav>
        <a href="/dash-akun#hero">Beranda</a>
        <a href="dash-akun.html#keunggulan">Keunggulan</a>
        <a href="dash-akun.html#testimoni">Testimoni</a>
        <a href="dash-akun.html#bimbel">Daftar Bimbel</a>
        <a href="dash-akun.html#faq">FAQ</a>
      </nav>
    </div>
    <div class="user-profile">
      <img src="img/download.jpeg" alt="Foto Profil">
      <span>{{ Auth::user()->nama }}</span>
    </div>
  </header>

  <!-- Main Content -->
  <main>
    <div class="left-content">
      <h1>({{ strtoupper($paket->nama_paket) }}) Paket Bimbel SKD {{ strtoupper($paket->nama_paket) }} 2025</h1>
      <p>Mulai belajar sekarang untuk meningkatkan pemahaman kamu menghadapi tes seleksi. Manfaatkan fasilitas belajar yang telah kami siapkan secara praktis dan eksklusif!</p>

      <h3>Tentang Paket</h3>
      <p><strong>Deskripsi</strong><br>
        Persiapkan dirimu menghadapi {{ strtoupper($paket->nama_paket) }} 2025 dengan paket bimbel SKD terlengkap! Latihan soal TWK, TIU, dan TKP disusun sesuai kisi-kisi terbaru, lengkap dengan pembahasan dan tryout berkala. Waktunya lolos SKD dengan nilai maksimal!
      </p>

      <h3>Apa saja yang kamu dapatkan?</h3>
      <ul>
        <li>Soal latihan lengkap TWK, TIU, dan TKP sesuai kisi-kisi terbaru</li>
        <li>Simulasi tryout real-time dan pembahasan mudah dipahami</li>
        <li>Update materi sesuai perkembangan tes {{ strtoupper($paket->nama_paket) }} 2025</li>
      </ul>

      <div class="action-buttons">
        <a href="dash-akun.html#bimbel" class="btn-outline">Lihat Paket Lainnya</a>
        <button class="btn-filled" onclick="openPopup()">Beli Paket</button>
      </div>
    </div>

    <div class="right-card">
      <img src="img/Group-122.png" alt="Gambar Paket CPNS">
      <div class="content">
        <h4>Paket Bimbel SKD {{ strtoupper($paket->nama_paket) }}</h4>
        <div class="price">Rp. {{ number_format($paket->harga, 0, ',', '.') }}</div>
      </div>
    </div>
  </main>

  <div class="popup-overlay" id="popupOverlay">
    <div class="popup">
      <button class="close-btn" onclick="closePopup()">✕</button>
      <h2>Daftar Bimbel {{ strtoupper($paket->nama_paket) }}</h2>
      <p class="desc">Mohon isikan data diri anda dengan baik dan benar</p>

    <div class="form-group">
    <i>👤</i>
    <span>{{ Auth::user()->nama }}</span>
    </div>

    <div class="form-group">
    <i>📧</i>
    <span>{{ Auth::user()->email }}</span>
    </div>

    <div class="form-group">
    <i>📱</i>
    <span>{{ Auth::user()->telepon }}</span>
    </div>


      {{-- <span class="label">💳 Metode Pembayaran</span> --}}
      {{-- <div class="form-group">
        <select>
          <option>--Pilih Metode Pembayaran--</option>
          <option>Transfer Bank</option>
          <option>QRIS</option>
        </select>
      </div> --}}

      <div class="rekening">Nomor Rekening BCA a/n Razaka Academy</div>
      <div class="rekening-number">8796578900</div>

      <div class="total-harga">
        <span>Total Harga</span>
        <span>Rp. {{ number_format($paket->harga, 0, ',', '.') }}</span>
      </div>

      <form action="{{ route('paketpembelian.store') }}" method="POST">
  @csrf
  <input type="hidden" name="paket_id" value="{{ $paket->id }}">
  <input type="hidden" name="paket_nama" value="{{ $paket->nama_paket }}">
  
  <button type="submit" class="btn-confirm">
    Konfirmasi Pendaftaran
    <span>🟢</span>
  </button>
</form>

    </div>
  </div>

  <script>
    function openPopup() {
      document.getElementById('popupOverlay').classList.add('active');
    }

    function closePopup() {
      document.getElementById('popupOverlay').classList.remove('active');
    }
  </script>

  <!-- Footer -->
  <footer>
    <div class="footer-section">
      <div class="logo">Razaka Academy</div>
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
