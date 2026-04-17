<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tambah Sesi Kelas</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      background-color: #ffffff;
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

    main {
      flex: 1;
      padding: 30px;
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .topbar .user-profile {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .user-profile img {
      width: 35px;
      height: 35px;
      border-radius: 50%;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 20px;
    }

    .header h2 {
      display: flex;
      align-items: center;
      font-size: 20px;
    }

    .header h2 i {
      margin-right: 10px;
      font-size: 18px;
      background-color: #dcdcdc;
      border-radius: 50%;
      padding: 5px;
      cursor: pointer;
    }

    .btn-tryout {
      background-color: #152c52;
      color: white;
      padding: 10px 20px;
      border-radius: 999px;
      cursor: pointer;
      border: none;
      font-weight: bold;
    }

    .card-container {
      margin-top: 30px;
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
    }

    .card {
      width: 220px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      overflow: hidden;
      background-color: white;
    }

    .card-header {
      background-color: #152c52;
      color: white;
      padding: 15px;
      font-weight: bold;
    }

    .card-body {
      padding: 15px;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .card-body p {
      font-weight: bold;
    }

    .actions {
      display: flex;
      gap: 15px;
      justify-content: flex-start;
      margin-top: 5px;
    }

    .actions i {
      cursor: pointer;
      font-size: 16px;
    }

    .fa-trash {
      color: #e74c3c;
    }

    .fa-pen-to-square {
      color: #152c52;
    }

    .fa-circle-nodes {
      color: #152c52;
    }
    /* Modal */
  .modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 999;
    justify-content: center;
    align-items: center;
  }

  .modal-box {
    background: white;
    border-radius: 20px;
    width: 400px;
    padding: 30px;
    position: relative;
  }

  .modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
  }

  .modal-header h2 {
    font-size: 20px;
    font-weight: bold;
  }

  .btn-close {
    border: 2px solid #152c52;
    background: transparent;
    font-size: 18px;
    padding: 2px 8px;
    border-radius: 10px;
    cursor: pointer;
  }

  label {
    font-weight: bold;
    margin-top: 15px;
    display: block;
    color: #152c52;
  }

  .input {
    width: 100%;
    padding: 10px;
    border: 2px solid #152c52;
    border-radius: 5px;
    margin-top: 5px;
    margin-bottom: 10px;
  }

  .days-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 10px;
    margin-bottom: 20px;
  }

  .days-grid label {
    display: flex;
    align-items: center;
    gap: 5px;
    font-weight: bold;
    color: #152c52;
  }

  .modal-footer {
    display: flex;
    justify-content: flex-end;
  }

  .btn-next {
    background-color: #f7941e;
    color: white;
    border: none;
    padding: 10px 25px;
    border-radius: 20px;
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
      <div></div>
      <div class="user-profile">
        <span>Admin</span>
        <img src="https://via.placeholder.com/35" alt="user">
      </div>
    </div>

    <div class="header">
      <h2><i class="fa-solid fa-plus" onclick="openModal()"></i> Tambah Sesi Kelas</h2>
      <button class="btn-tryout">Manajemen Tryout</button>
    </div>
    @if (session('success'))
  <div style="margin-top: 20px; padding: 15px; background-color: #d4edda; color: #155724; border-radius: 8px; border: 1px solid #c3e6cb;">
    {{ session('success') }}
  </div>
@endif

    <div class="card-container">
  @foreach($paketBimbel as $paket)
    <div class="card">
      <div class="card-header">{{ strtoupper($paket->nama_paket) }}</div>
      <div class="card-body">
        <p class="desc">{{ $paket->nama_kelas }}</p>

        <div class="info-row">
          <span class="label">{{ $paket->deskripsi }}</span>
        </div>

        <div class="info-row">
          <span class="label">Kuota:</span>
          <span class="value">{{ $paket->kuota_peserta }} Peserta</span>
        </div>

        <div class="info-row">
          <span class="label">Harga:</span>
          <span class="value">Rp {{ number_format($paket->harga, 0, ',', '.') }}</span>
        </div>

        <div class="actions">
          <a href="{{ route('materi.index', $paket->id) }}" class="btn-detail">Detail</a>
          <a href="{{ route('absensi.index', $paket->id) }}" class="btn-detail">Absensi</a>
        </div>
      </div>
    </div>
  @endforeach
</div>

    {{-- <div class="card-container">
      <div class="card">
        <div class="card-header">Sesi 1</div>
        <div class="card-body">
          <p>Detail</p>
          <div class="actions">
            <i class="fa-solid fa-circle-nodes"></i>
            <i class="fa-solid fa-pen-to-square"></i>
            <i class="fa-solid fa-trash"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">Sesi 2</div>
        <div class="card-body">
          <p>Detail</p>
          <div class="actions">
            <i class="fa-solid fa-circle-nodes"></i>
            <i class="fa-solid fa-pen-to-square"></i>
            <i class="fa-solid fa-trash"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">Sesi 3</div>
        <div class="card-body">
          <p>Detail</p>
          <div class="actions">
            <i class="fa-solid fa-circle-nodes"></i>
            <i class="fa-solid fa-pen-to-square"></i>
            <i class="fa-solid fa-trash"></i>
          </div>
        </div>
      </div>
    </div> --}}
  </main>

  <!-- Modal Pop-up -->
<div id="modalSesi" class="modal-overlay">
  <div class="modal-box">
    <div class="modal-header">
      <h2>Info Dasar Sesi Kelas</h2>
      <button onclick="closeModal()" class="btn-close">✕</button>
    </div>
    <form action="{{ route('paket.store') }}" method="POST">
  @csrf
  @if ($errors->any())
  <div style="margin-bottom: 15px; background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 6px; border: 1px solid #f5c6cb;">
    <ul style="margin: 0; padding-left: 20px;">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
  <label>Jenis Paket</label>
  <select name="nama_paket" class="input" required>
    <option value="">Jenis Kelas</option>
    <option value="cpns">CPNS</option>
    <option value="pppk">PPPK</option>
    <option value="polri">POLRI</option>
    <option value="tryout_satuan">Tryout Satuan</option>
  </select>

  <label>Nama Kelas</label>
  <input name="nama_kelas" type="text" class="input" placeholder="Contoh: CP1/TWK" required />

  <label>Deskripsi Kelas</label>
  <input name="deskripsi" type="text" class="input" placeholder="Contoh: Penjelasan Singkat tentang Kelas" required />

  <label>Kuota siswa</label>
  <input name="kuota_peserta" type="number" class="input" placeholder="Contoh: 30" required />

  <label>Harga</label>
  <input name="harga" type="number" class="input" placeholder="Contoh: 150000" required />

  <div class="modal-footer">
    <button type="submit" class="btn-next">Selanjutnya</button>
  </div>
</form>
  </div>
</div>

<script>
  // Buka modal
  function openModal() {
    document.getElementById("modalSesi").style.display = "flex";
  }

  // Tutup modal
  function closeModal() {
    document.getElementById("modalSesi").style.display = "none";
  }
</script>
<script>
    function toggleSubMenu(item) {
      item.classList.toggle('active');
    }
  </script>
</body>
</html>
