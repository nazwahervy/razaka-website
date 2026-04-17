<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>{{ $materi->judul_materi }} - Download</title>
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
      padding: 2rem;
      max-width: 1000px;
      margin: 0 auto;
    }
    h2 {
      font-size: 1.5rem;
      margin-bottom: 1.5rem;
    }
    .back {
      display: inline-block;
      margin-bottom: 1rem;
      color: #1E3557;
      text-decoration: none;
      font-weight: bold;
    }
    .pdf-preview {
      background-color: #333;
      color: white;
      padding: 1rem;
      border-radius: 8px 8px 0 0;
      font-weight: bold;
    }
    .content-box {
      background-color: #fff;
      padding: 2rem;
      border-radius: 0 0 8px 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .content-box h3 {
      color: #444;
    }
    .btn-download {
      display: inline-block;
      margin-top: 2rem;
      background-color: #F68700;
      color: white;
      padding: 0.8rem 1.5rem;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      text-decoration: none;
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
      <a href="{{ url()->previous() }}" style="color: white; text-decoration: none;">&larr;</a>
      <strong> {{ $materi->judul_materi }}</strong>
    </div>
    <div class="profile">
      <img src="#" alt="Foto Profil" style="width: 35px; height: 35px; border-radius: 50%;">
      {{ Auth::user()->nama ?? 'Peserta' }}
    </div>
  </header>

  <div class="container">
    <div class="pdf-preview">{{ basename($materi->file_path) }}</div>
    <div class="content-box">
      <h3>{{ strtoupper($materi->judul_materi) }}</h3>
      <p>{!! nl2br(e($materi->deskripsi)) !!}</p>
      
      <a class="btn-download" href="{{ asset('storage/' . $materi->file_path) }}" download>Download Materi</a>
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
