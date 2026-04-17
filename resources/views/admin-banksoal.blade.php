<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Bank Soal - Admin</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f8f9fa;
      display: flex;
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
      flex-grow: 1;
      padding: 30px;
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .cards-container {
      display: flex;
      gap: 20px;
      margin-top: 30px;
    }

    .card {
      width: 250px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .card .header {
      background-color: #1e3a6a;
      color: white;
      padding: 20px;
      font-weight: bold;
      font-size: 16px;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }

    .card .body {
      padding: 10px 20px;
    }

    .card .footer {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      padding: 10px 20px;
    }

    .card .footer img {
      cursor: pointer;
      width: 20px;
    }

    .add-btn {
      background: #1e3a6a;
      color: white;
      font-weight: bold;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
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
      <div class="add-btn" onclick="openPopup()">➕ Tambah Paket Tryout</div>
    </div>

    <div class="cards-container">
    @forelse ($jenisSoalList as $soal)
        <div class="card">
        <div class="header">{{ $soal->nama }}</div>
        <div class="body" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        Kategori: {{ $soal->kategori }}<br>
        Batas Nilai: {{ $soal->ambang_batas }}
    </div>
    <a href="/buatsoal?jenis={{ $soal->id }}"
       style="padding: 8px 16px; background-color: #1e3a6a; color: white; text-decoration: none; border-radius: 6px; margin-left: 10px;">
        Detail
    </a>
</div>

        <div class="actions">
            <i class="fa-solid fa-trash"></i>
        </div>
        </div>
    @empty
        <p>Tidak ada paket tryout yang tersedia.</p>
    @endforelse
    </div>

  </main>

  <form id="popupModal" method="POST" action="{{ route('banksoal.store') }}" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.4); z-index: 1000; justify-content: center; align-items: center;">
  @csrf
  <div style="background: white; padding: 30px; border-radius: 20px; width: 400px; position: relative;">
    <h2 style="text-align: center; margin-top: 0;">Tambah Paket Tryout</h2>

    <!-- Nama Paket Tryout -->
    <label for="namaPaket" style="font-weight: bold;">Nama Paket Tryout</label>
    <input type="text" id="namaPaket" name="nama" required style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 8px; border: 2px solid #152c52; margin-bottom: 15px;" />

    <!-- Kategori -->
    <label for="kategori" style="font-weight: bold;">Kategori</label>
    <select id="kategori" name="kategori" required style="width: 100%; padding: 10px; border-radius: 8px; border: 2px solid #152c52; margin-bottom: 15px;">
      <option value="">-- Pilih Kategori --</option>
      <option value="TWK">TWK</option>
      <option value="TIU">TIU</option>
      <option value="TKP">TKP</option>
      <option value="Full">Full</option>
    </select>

    <!-- Ambang Batas -->
    <label for="ambangBatas" style="font-weight: bold;">Ambang Batas</label>
    <input type="number" id="ambangBatas" name="ambang_batas" min="0" required style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 8px; border: 2px solid #152c52; margin-bottom: 20px;" />

    <!-- Tombol -->
    <button type="submit" style="float: right; background-color: #f28c28; color: white; border: none; padding: 10px 20px; border-radius: 20px; cursor: pointer;">Simpan</button>
    <button type="button" onclick="closePopup()" style="position: absolute; top: 15px; right: 15px; background: none; border: 2px solid #ccc; border-radius: 10px; padding: 4px 10px; font-size: 14px; cursor: pointer;">✕</button>
  </div>
</form>

</div>

  <script>
  function openPopup() {
    document.getElementById("popupModal").style.display = "flex";
  }

  function closePopup() {
    document.getElementById("popupModal").style.display = "none";
  }

  function submitJenisSoal() {
    const input = document.getElementById("jenisSoalInput").value.trim();
    if (input === "") {
      alert("Silakan isi Nama Jenis Soal terlebih dahulu.");
      return;
    }

    // Simpan data di localStorage (opsional) atau AJAX
    // localStorage.setItem("jenisSoal", input);

    // Arahkan ke halaman tambah soal
    window.location.href = "adm-tambahsoal.html";
  }
</script>


  <script>
    function toggleSubMenu(element) {
      const submenu = element.querySelector('.submenu');
      submenu.style.display = submenu.style.display === 'flex' ? 'none' : 'flex';
    }
  </script>
</body>
</html>
