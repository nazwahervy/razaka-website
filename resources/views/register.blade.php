<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Akun - Razaka Academy</title>
  <style>
    :root {
      --primary: #1E3557;
      --accent: #F68700;
      --light-blue: #EAF5FF;
    }

    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      display: flex;
      min-height: 100vh;
    }

    .left {
      flex: 1;
      background-color: var(--light-blue);
      padding: 60px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .left h1 {
      color: var(--primary);
      font-size: 28px;
      margin-bottom: 20px;
    }

    .left p {
      color: #333;
      font-size: 16px;
      margin-bottom: 40px;
    }

    .left img {
      width: 100%;
      max-width: 400px;
      height: auto;
    }

    .right {
      flex: 1;
      background-color: var(--primary);
      padding: 60px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      color: white;
    }

    .right h2 {
      font-size: 28px;
      margin-bottom: 10px;
    }

    .right p {
      font-size: 14px;
      margin-bottom: 30px;
      color: #ddd;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      font-size: 14px;
      margin-bottom: 6px;
      color: white;
    }

    .form-group input {
      width: 100%;
      padding: 12px 16px;
      border-radius: 8px;
      border: none;
      font-size: 14px;
    }

    .form-group input::placeholder {
      color: #999;
    }

    .form-icon-group {
      position: relative;
    }

    .form-icon-group input {
      padding-left: 42px;
    }

    .form-icon-group img {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      width: 20px;
    }

    .password-toggle {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
    }

    button {
      width: 100%;
      padding: 12px;
      border: none;
      background-color: var(--accent);
      color: white;
      font-size: 16px;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
    }

    .login-link {
      margin-top: 20px;
      text-align: center;
      font-size: 14px;
    }

    .login-link a {
      color: white;
      font-weight: bold;
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      body {
        flex-direction: column;
      }

      .left, .right {
        padding: 40px 20px;
        flex: none;
        width: 100%;
      }

      .left {
        order: 2;
        text-align: center;
      }

      .left img {
        margin: auto;
      }
    }
  </style>
</head>
<body>

  <div class="left">
    <h1>Tingkatkan Pengetahuanmu <br> bersama Razaka Academy</h1>
    <p>Ikuti try out online kami dan dapatkan bantuan dari tutor berpengalaman untuk meraih tujuan akademismu.</p>
    <img src="img/ilustrasi.png" alt="Ilustrasi Belajar">
  </div>

  <div class="right">
    <h2>Daftar Akun</h2>
    <p>Mulailah mengerjakan tryoutmu!</p>

    <form action="{{ route('register') }}" method="POST">
    @csrf

    {{-- Tampilkan pesan error --}}
    @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tampilkan pesan sukses --}}
    @if (session('success'))
        <div style="color: green; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <div class="form-icon-group">
            <input type="text" name="nama" placeholder="Masukkan Nama" value="{{ old('nama') }}" required>
        </div>
    </div>

    <div class="form-group">
        <label>Email</label>
        <div class="form-icon-group">
            <input type="email" name="email" placeholder="Masukkan Email" value="{{ old('email') }}" required>
        </div>
    </div>

    <div class="form-group">
        <label>Telepon</label>
        <div class="form-icon-group">
            <input type="text" name="telepon" placeholder="Masukkan Telepon" value="{{ old('telepon') }}" required>
        </div>
    </div>

    <div class="form-group">
        <label>Password</label>
        <div class="form-icon-group">
            <input type="password" name="password" placeholder="Masukkan Password" required>
        </div>
    </div>

    <div class="form-group">
        <label>Konfirmasi Password</label>
        <div class="form-icon-group">
            <input type="password" name="password_confirmation" placeholder="Masukkan Konfirmasi Password" required>
        </div>
    </div>

    <button type="submit">Daftar</button>

    <div class="login-link">
        Sudah pernah daftar? <a href="{{ url('/login') }}">Login di sini</a>
    </div>
</form>

  </div>

</body>
</html>
