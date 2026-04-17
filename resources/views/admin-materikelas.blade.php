<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tambah Materi - Admin</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      background-color: #f9f9f9;
    }

    .sidebar {
      width: 250px;
      background-color: #152c52;
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 20px;
      min-height: 100vh;
    }

    .sidebar h2 {
      font-size: 18px;
      margin-bottom: 20px;
    }

    .menu-item {
      padding: 10px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .menu-item:hover {
      background-color: #1e3a6a;
    }

    .logout {
      color: #e74c3c;
      cursor: pointer;
      padding: 10px;
    }

    .submenu {
      padding-left: 15px;
      display: none;
      flex-direction: column;
    }

    .submenu a {
      color: white;
      text-decoration: none;
      margin: 5px 0;
    }

    main {
      flex-grow: 1;
      padding: 30px;
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .topbar h3 {
      font-size: 20px;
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
    }

    .add-btn {
      font-weight: bold;
      background-color: #e4e7ee;
      padding: 8px 14px;
      border-radius: 8px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 20px;
    }

    .card-container {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .card {
      width: 250px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
      overflow: hidden;
      background-color: white;
    }

    .card .header {
      background-color: #1e3a6a;
      color: white;
      padding: 15px;
      font-weight: bold;
    }

    .card .body {
      padding: 15px;
      font-size: 14px;
    }

    .card .footer {
      display: flex;
      justify-content: flex-end;
      padding: 10px 15px;
      gap: 10px;
    }

    .card .footer img {
      width: 30px;
      cursor: pointer;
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

  <main>
    <div class="topbar">
      <div><strong>Tambah Materi</strong></div>
      <div class="user-profile">
        <span>Admin</span>
        <img src="https://via.placeholder.com/35" alt="User" />
      </div>
    </div>

    <div class="add-btn" onclick="location.href='{{ route('materi.create', ['id' => $paketBimbelId]) }}'">➕ Tambah Materi</div>

    <div class="card-container">
      @if ($materiList->isEmpty())
  <p>Belum ada materi tersedia.</p>
@endif

      @foreach ($materiList as $materi)
<div class="card">
  <div class="header">{{ $materi->judul_materi }}</div>
  <div class="body">{{ Str::limit($materi->isi, 100) }}</div>
  <div class="footer">
    <img src="{{ asset('img/icon-download.jpg') }}" alt="Download" />
    <img src="{{ asset('img/icon-edit.jpg') }}" alt="Edit" />
    <img src="{{ asset('img/icon-delete.jpg') }}" alt="Delete" />
  </div>
</div>
@endforeach


  </main>

  <script>
    function toggleSubMenu(element) {
      const submenu = element.querySelector('.submenu');
      submenu.style.display = submenu.style.display === 'flex' ? 'none' : 'flex';
    }
  </script>
</body>
</html>
