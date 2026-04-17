<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard Admin</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      min-height: 100vh;
      background-color: #f7f7f7;
      color: #1E3557;
    }

    .sidebar {
      width: 250px;
      background-color: #1E3557;
      color: white;
      padding: 1rem;
min-height:100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .sidebar h2 {
      margin-bottom: 2rem;
      font-size: 1.2rem;
    }

    .menu-item {
      margin-bottom: 1rem;
      cursor: pointer;
      position: relative;
    }

    .menu-item:hover {
      opacity: 0.9;
    }

    .menu-item > span {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: bold;
    }

    .submenu {
      margin-top: 0.5rem;
      margin-left: 1.5rem;
      display: none;
      flex-direction: column;
    }

    .submenu a {
      color: #fff;
      text-decoration: none;
      font-size: 0.9rem;
      margin: 4px 0;
    }

    .menu-item.active .submenu {
      display: flex;
    }

    .logout {
      color: #ff6b6b;
      font-weight: bold;
      cursor: pointer;
    }

    .main-content {
      flex: 1;
      padding: 2rem;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .welcome-box {
      display: flex;
      background-color: #1E3557;
      color: white;
      padding: 1.5rem;
      border-radius: 12px;
      margin: 2rem 0;
      justify-content: space-between;
      align-items: center;
    }

    .welcome-box img {
      height: 120px;
    }

    .stats-container {
      display: flex;
      gap: 1rem;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
    }

    .stat-box {
      background: white;
      flex: 1;
      min-width: 180px;
      padding: 1rem;
      border-radius: 12px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .stat-box.red {
      background-color: #ffe5e5;
      color: #900;
    }

    .stat-box .avatar {
      width: 25px;
      height: 25px;
      border-radius: 50%;
      margin-right: 5px;
    }

    .chart-container {
      display: flex;
      gap: 1rem;
      margin-top: 1rem;
      flex-wrap: wrap;
    }

    .chart-box {
      background: white;
      border-radius: 12px;
      flex: 1;
      min-width: 300px;
      padding: 1rem;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .schedule-box {
      background: white;
      padding: 1rem;
      border-radius: 12px;
      flex: 1;
      margin-left: 1rem;
    }

    .schedule-date {
      font-weight: bold;
      font-size: 1.5rem;
    }

    .schedule-card {
      background: #fff8f0;
      padding: 0.8rem;
      border-radius: 8px;
      margin-top: 0.8rem;
    }

    .right-img {
      height: 150px;
    }
  </style>
</head>
<body>

  <aside class="sidebar">
    <div>
    <h2>RAZAKA ACADEMY ●●●</h2>
    <a href="/admin-dash" style="text-decoration: none; color: inherit;">
        <div class="menu-item"><span>🏠 Dashboard</span></div>
    </a>
    <div class="menu-item" onclick="toggleSubMenu(this)">
        <span>👥 Manajemen Siswa ▾</span>
        <div class="submenu">
        <a href="adm-data-siswa.html">Data Siswa</a>
        <a href="/admin-validasi">Validasi Akun</a>
        </div>
    </div>
    <a href="/admin-kelas" style="text-decoration: none; color: inherit;">
        <div class="menu-item"><span>🏫 Manajemen Kelas</span></div>
    </a>
    <a href="/admin-banksoal" style="text-decoration: none; color: inherit;">
        <div class="menu-item"><span>📚 Bank Soal</span></div>
    </a>
    <a href="#" style="text-decoration: none; color: inherit;">
        <div class="menu-item"><span>ℹ️ Informasi Akun</span></div>
    </a>
    </div>
    <div class="logout">⏻ Keluar</div>
  </aside>

  <main class="main-content">
    <div class="header">
      <h2>Dashboard</h2>
      <div>
        Admin <img src="#" alt="profile" style="width: 35px; height: 35px; border-radius: 50%;">
      </div>
    </div>

    <div class="welcome-box">
      <div>
        <h3>Welcome Back , Admin</h3>
        <p>Selamat datang kembali, Admin! Kehadiranmu kembali di <br> Razaka Academy adalah semangat baru bagi kami semua. Semoga <br> energi positif dan inspirasimu terus mengalir seperti biasa!</p>
      </div>
      <img src="admin-welcome.png" alt="Welcome Admin">
    </div>

    <div class="stats-container">
      <div class="stat-box">
        <h4>Jumlah Paket Bimbel</h4>
        <p><strong>3 Bimbel</strong></p>
      </div>
      <div class="stat-box">
        <h4>Jumlah Siswa</h4>
        <p><strong>120 Siswa</strong></p>
      </div>
      <div class="stat-box">
        <h4>Jumlah Pengajar</h4>
        <p><strong>2</strong></p>
      </div>
      <div class="stat-box">
        <h4>Visitor</h4>
        <p><strong>20</strong></p>
      </div>
    </div>

    <div class="stats-container">
      <div class="stat-box red">
        <h4>Masa Tegang Siswa</h4>
        <p>delimamalin@gmail.com<br>delimamalin@gmail.com<br>delimamalin@gmail.com</p>
      </div>
      <div class="stat-box">
        <h4>Akun Menunggu Validasi</h4>
        <p>
          <img class="avatar" src="#" alt="avatar1"> delimamalin@gmail.com<br>
          <img class="avatar" src="#" alt="avatar2"> delimamalin@gmail.com<br>
          <img class="avatar" src="#" alt="avatar3"> delimamalin@gmail.com
        </p>
      </div>
      <div class="schedule-box">
        <h4>Jadwal Kelas Mendatang</h4>
        <div class="schedule-card">
          <div><strong>25 May</strong> - Sesi 1 CPNS</div>
          <div>10.30–11.30 WIB</div>
        </div>
        <div class="schedule-card">
          <div><strong>25 May</strong> - Sesi 2 CPNS</div>
          <div>11.30–12.30 WIB</div>
        </div>
      </div>
      <img class="right-img" src="admin-jadwal.png" alt="Admin Jadwal">
    </div>

    <div class="chart-container">
      <div class="chart-box">
        <h4>Statistik Tryout</h4>
        <img src="tryout-chart.png" alt="Chart Tryout" width="100%">
      </div>
      <div class="chart-box">
        <h4>Statistik Peserta</h4>
        <img src="peserta-chart.png" alt="Chart Peserta" width="100%">
      </div>
    </div>
  </main>

  <script>
    function toggleSubMenu(item) {
      item.classList.toggle('active');
    }
  </script>

</body>
</html>
