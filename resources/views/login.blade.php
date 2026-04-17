<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Razaka Academy</title>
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
      font-size: 28px;
      color: var(--primary);
      max-width: 400px;
      margin-bottom: 40px;
    }

    .left img {
      max-width: 400px;
      width: 100%;
      height: auto;
    }

    .right {
      flex: 1;
      background-color: var(--primary);
      color: white;
      padding: 60px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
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
    }

    .form-icon-group {
      position: relative;
    }

    .form-icon-group input {
      width: 100%;
      padding: 12px 16px 12px 42px;
      border-radius: 8px;
      border: none;
      font-size: 14px;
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

    .form-links {
      display: flex;
      justify-content: space-between;
      font-size: 13px;
      margin-top: 6px;
      margin-bottom: 24px;
    }

    .form-links a {
      color: #fff;
      text-decoration: underline;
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

    .register-link {
      margin-top: 24px;
      text-align: center;
      font-size: 14px;
    }

    .register-link a {
      color: white;
      font-weight: bold;
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      body {
        flex-direction: column;
      }

      .left, .right {
        flex: none;
        width: 100%;
        padding: 40px 20px;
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
    <h1>Belajar jadi lebih mudah dan terarah</h1>
    <img src="img/ilustrasi-login.png" alt="Ilustrasi Belajar">
  </div>

  <div class="right">
    <h2>Selamat Datang Kembali!</h2>
    <p>Mulailah mengerjakan tryoutmu!</p>

    <form action="{{ url('/login') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Email</label>
        <div class="form-icon-group">
            <!-- <img src="ICON_EMAIL_URL" alt="icon email"> -->
            <input type="email" name="email" placeholder="Masukkan Email" required>
        </div>
        @error('email')
            <small style="color: red">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label>Password</label>
        <div class="form-icon-group">
            <!-- <img src="ICON_LOCK_URL" alt="icon password"> -->
            <input type="password" name="password" placeholder="Masukkan Password" required>
        </div>
        @error('password')
            <small style="color: red">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-links">
        <span></span>
        <a href="#">Lupa Password?</a>
    </div>

    <button type="submit">Masuk</button>

    <div class="register-link">
        Belum punya akun? <a href="{{ url('/register') }}">Daftar Sekarang!</a>
    </div>

    @if($errors->has('login'))
        <div style="color: red; margin-top: 10px;">
            {{ $errors->first('login') }}
        </div>
    @endif
</form>
  </div>

</body>
</html>
