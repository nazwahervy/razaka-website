<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tambah Materi</title>
  <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      background-color: #fdfdfd;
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

    .logout {
      color: #e74c3c;
      cursor: pointer;
      padding: 10px;
    }

    main {
      flex-grow: 1;
      padding: 30px;
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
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

    h2 {
      font-size: 20px;
      margin-bottom: 20px;
    }

    label {
      font-weight: bold;
      margin-top: 15px;
      display: block;
    }

    input[type="text"],
    select {
      width: 100%;
      padding: 10px;
      border: 2px solid #1e3a6a;
      border-radius: 4px;
      margin-top: 5px;
    }

    .quill-editor {
      height: 200px;
      margin-top: 5px;
      margin-bottom: 20px;
    }

    .upload-box {
      margin-top: 20px;
      padding: 30px;
      border: 2px dashed #1e3a6a;
      text-align: center;
      border-radius: 8px;
      background-color: #fff;
    }

    .upload-box img {
      width: 50px;
      margin-bottom: 10px;
    }

    .btn-upload {
      margin-top: 10px;
      padding: 8px 20px;
      background-color: orange;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .btn-simpan {
      margin-top: 30px;
      padding: 10px 30px;
      background-color: orange;
      color: white;
      border: none;
      border-radius: 4px;
      float: right;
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
      <h2>Tambah Materi</h2>
      <div class="user-profile">
        <span>Admin</span>
        <img src="https://via.placeholder.com/35" alt="User" />
      </div>
    </div>

    <form action="{{ route('materi.store') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <label for="judul">Judul Materi</label>
  <input type="text" id="judul" name="judul_materi" placeholder="Masukkan judul materi" required>

  <label for="deskripsi">Deskripsi</label>
  <input type="hidden" name="deskripsi" id="deskripsi">
  <div id="editor" class="quill-editor"></div>

  <div class="upload-box">
    <img src="https://cdn-icons-png.flaticon.com/512/724/724933.png" alt="upload" />
    <p>browse file to upload</p>
    <input type="file" id="file" name="file_path" style="display: none;" required>
    <button type="button" class="btn-upload" onclick="document.getElementById('file').click()">Upload</button>
  </div>

  <input type="hidden" name="paket_bimbel_id" value="{{ $paket_id }}"> <!-- <- pastikan ini ada -->

  <button type="submit" class="btn-simpan">Simpan</button>
</form>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
  const quill = new Quill('#editor', { theme: 'snow' });
  document.querySelector('form').onsubmit = function () {
    document.getElementById('deskripsi').value = quill.root.innerHTML;
  };
</script>

  </main>

  <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
  {{-- <script>
    new Quill('#editor', {
      theme: 'snow'
    });

    function toggleSubMenu(el) {
      const submenu = el.querySelector('.submenu');
      submenu.style.display = submenu.style.display === 'flex' ? 'none' : 'flex';
    }
  </script> --}}
</body>
</html>
