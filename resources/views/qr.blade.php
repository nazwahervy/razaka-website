<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>QR Code Absensi</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9f9;
      color: #1E3557;
    }

    header {
      background-color: #1E3557;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
    }

    .profile {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .container {
      max-width: 800px;
      margin: 2rem auto;
      padding: 0 1.5rem;
    }

    .back {
      color: #1E3557;
      text-decoration: none;
      font-weight: bold;
      display: inline-block;
      margin-bottom: 1.5rem;
    }

    .qr-box {
      background-color: white;
      border: 1px solid #ccc;
      border-radius: 12px;
      padding: 2rem;
      text-align: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .qr-box img {
      width: 220px;
      height: 220px;
    }

    .qr-code-label {
      margin-top: 1rem;
      background-color: #1E3557;
      color: white;
      padding: 0.75rem;
      border-radius: 0 0 8px 8px;
      font-weight: bold;
    }

    footer {
      background-color: #1E3557;
      color: white;
      padding: 2rem;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
    }

    .footer-section {
      margin-bottom: 1rem;
      max-width: 300px;
    }

    .footer-section h4 {
      margin-bottom: 0.8rem;
    }

    .footer-bottom {
      text-align: center;
      width: 100%;
      margin-top: 2rem;
      border-top: 1px solid #fff2;
      padding-top: 1rem;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

  <header>
    <div>
      <a href="{{ url('/akun-peserta') }}" style="color: white; text-decoration: none;">&larr;</a>
      <strong> QR Code Absensi Peserta</strong>
    </div>
    <div class="profile">
      <img src="{{ asset('storage/foto/' . $user->foto ?? 'default.jpg') }}" alt="Foto Profil" style="width: 35px; height: 35px; border-radius: 50%;">
      {{ $user->name }}
    </div>
  </header>

  <div class="container">
    <div class="qr-box">
      {!! $qrcode !!}
      <div class="qr-code-label">
        ABSENSI|RAZAKA|{{ $user->id }}|{{ $user->nama }}
    </div>
    </div>
  </div>

  <footer>
    <div class="footer-section">
      <h3>Razaka Academy</h3>
      <p>razakaacademy@gmail.com<br>
        Jl. Hibah Ibrahim, Rw. Sari, Kec. Kota Baru, Kota Jambi, Jambi 36361<br>
        +62 8123-456-789</p>
    </div>

    <div class="footer-section">
      <h4>Layanan</h4>
      <p>Bimbel CPNS<br>Bimbel PPPK<br>Bimbel POLRI</p>
    </div>

    <div class="footer-section">
      <h4>Halaman</h4>
      <p>Kebijakan Privasi<br>Syarat dan Ketentuan<br>Testimoni</p>
    </div>

    <div class="footer-bottom">
      &copy; Copyright 2025, All Reserved by Razaka Academy
    </div>
  </footer>

</body>
</html>
