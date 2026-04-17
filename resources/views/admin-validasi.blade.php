<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Validasi Data</title>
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
    }

    .menu-item > span {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-weight: bold;
      font-size: 0.95rem;
    }

    .menu-item a, .menu-item > span {
      text-decoration: none;
      color: white;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .submenu {
      display: none;
      flex-direction: column;
      margin-left: 1.5rem;
      margin-top: 0.5rem;
    }

    .submenu a {
      text-decoration: none;
      color: white;
      font-size: 0.9rem;
      margin-bottom: 0.3rem;
    }

    .menu-item.active .submenu {
      display: flex;
    }

    .menu-item.active > span::after {
      content: "▲";
      font-size: 0.6rem;
      margin-left: auto;
    }

    .menu-item > span::after {
      content: "▼";
      font-size: 0.6rem;
      margin-left: auto;
    }

    .logout {
      color: #ff6b6b;
      font-weight: bold;
      cursor: pointer;
      margin-top: 2rem;
    }

    .main-content {
      flex: 1;
      padding: 2rem;
    }

    .main-content h2 {
      margin-bottom: 1rem;
      color: #1E3557;
    }

    .search-bar {
      width: 100%;
      max-width: 500px;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      border: 1px solid #ccc;
      border-radius: 8px;
      padding: 0.5rem 1rem;
      background: white;
    }

    .search-bar input {
      border: none;
      outline: none;
      width: 100%;
      font-size: 1rem;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      border-radius: 8px;
      overflow: hidden;
    }

    th {
      background-color: #1E3557;
      color: white;
      padding: 0.75rem;
      text-align: left;
      font-size: 0.95rem;
    }

    td {
      padding: 0.75rem;
      border-bottom: 1px solid #eee;
      font-size: 0.95rem;
    }

    .btn-validasi {
      background-color: #1E3557;
      color: white;
      padding: 5px 12px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      font-size: 0.85rem;
    }

    .btn-tolak {
      background-color: #F68700;
      color: white;
      padding: 5px 12px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      font-size: 0.85rem;
      margin-left: 0.5rem;
    }

    .btn-tolak:hover {
      background-color: #e06d00;
    }

    .status-valid {
      color: green;
      font-weight: bold;
    }

    .status-tolak {
      color: red;
      font-weight: bold;
    }

  </style>
</head>
<body>

  <aside class="sidebar">
    <div>
      <h2>RAZAKA ACADEMY ●●●</h2>

      <div class="menu-item">
        <a href="/admin-dash"><span>🏠 Dashboard</span></a>
      </div>

      <div class="menu-item" onclick="toggleSubMenu(this)">
        <span>👥 Manajemen Siswa</span>
        <div class="submenu">
          <a href="adm-data-siswa.html">Data Siswa</a>
          <a href="/admin-validasi">Validasi Akun</a>
        </div>
      </div>

      <div class="menu-item">
        <a href="/admin-kelas"><span>🏫 Manajemen Kelas</span></a>
      </div>

      <div class="menu-item">
        <a href="/admin-banksoal"><span>📚 Bank Soal</span></a>
      </div>

      <div class="menu-item">
        <a href="#"><span>ℹ️ Informasi Akun</span></a>
      </div>
    </div>

    <div class="logout">⏻ Keluar</div>
  </aside>

  <div class="main-content">
    <h2>Validasi data</h2>

    <div class="search-bar">
      🔍 <input type="text" placeholder="Cari">
    </div>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Jenis Bimbel</th>
          <th>No. Telpon</th>
          <th>Tanggal Daftar</th>
          <th>Validasi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($pembelian as $index => $item)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td>{{ $item->user->nama }}</td>
          <td>{{ $item->user->email }}</td>
          <td>{{ strtoupper($item->paketBimbel->nama_paket) }}</td>
          <td>{{ $item->user->telepon }}</td>
          <td>{{ $item->created_at->format('d/m/Y') }}</td>
          <td>
            @if ($item->status_verifikasi === 'valid')
              <span class="status-valid">Tervalidasi</span>
            @elseif ($item->status_verifikasi === 'tidak_valid')
              <span class="status-tolak">Ditolak</span>
            @else
              <form method="POST" action="{{ route('admin.validasi.update', $item->id) }}">
                @csrf
                @method('PATCH')
                <button class="btn-validasi" name="status" value="valid">Validasi</button>
                <button class="btn-tolak" name="status" value="tidak_valid">Tolak</button>
              </form>
            @endif
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <script>
    function toggleSubMenu(item) {
      item.classList.toggle('active');
    }
  </script>

</body>
</html>
