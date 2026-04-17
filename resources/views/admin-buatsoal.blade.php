<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Bank Soal - Razaka Academy</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
    }

    /* Sidebar */
    .sidebar {
      width: 230px;
      background-color: #1d3557;
      color: white;
      padding: 20px;
      height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .sidebar h2 {
      font-size: 18px;
      margin-bottom: 20px;
    }

    .menu-item, .logout {
      padding: 10px 0;
      cursor: pointer;
    }

    .submenu {
      display: none;
      margin-left: 15px;
      flex-direction: column;
    }

    .submenu.open {
      display: flex;
    }

    .submenu a {
      color: white;
      text-decoration: none;
      margin: 5px 0;
      font-size: 14px;
    }

    .logout {
      color: #ff6b6b;
    }

    /* Main */
    .main-content {
      flex: 1;
      padding: 20px;
      background: #f8f9fa;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .add-btn {
      background: #1d3557;
      color: white;
      padding: 8px 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .top-bar input[type="text"] {
      padding: 6px 10px;
      width: 250px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    /* Table */
    table {
      width: 100%;
      margin-top: 20px;
      border-collapse: collapse;
      background: white;
    }

    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
      font-size: 14px;
    }

    th {
      background-color: #edf2f4;
    }

    .edit-btn, .delete-btn {
      padding: 4px 8px;
      margin-right: 5px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 13px;
    }

    .edit-btn {
      background-color: #4a90e2;
      color: white;
    }

    .delete-btn {
      background-color: #e74c3c;
      color: white;
    }

    /* Popup */
    .popup {
      display: none;
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0, 0, 0, 0.4);
      justify-content: center;
      align-items: center;
      z-index: 999;
    }

    .popup-content {
      background: white;
      padding: 20px;
      border-radius: 10px;
      width: 600px;
      max-height: 90vh;
      overflow-y: auto;
    }

    .popup-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;
    }

    .popup-header button {
      background: none;
      border: none;
      font-size: 18px;
      cursor: pointer;
    }

    .popup-body label {
      margin-top: 10px;
      display: block;
      font-weight: bold;
      font-size: 14px;
    }

    .popup-body input[type="text"],
    .popup-body textarea {
      width: 100%;
      margin-top: 5px;
      padding: 8px;
      border: 1px solid #1d3557;
      border-radius: 5px;
      font-size: 14px;
    }

    .popup-body .save-btn {
      margin-top: 15px;
      background: #f77f00;
      color: white;
      padding: 8px 14px;
      border: none;
      border-radius: 6px;
      float: right;
      cursor: pointer;
    }

    .popup-body .radio-group {
      display: flex;
      gap: 15px;
      margin-top: 5px;
    }

    .popup-body .radio-group label {
      font-weight: normal;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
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
      <div class="menu-item"><span>ℹ️ Informasi Akun</span></div>
    </div>
    <div class="logout">⏻ Keluar</div>
  </aside>

  <!-- Main -->
  <main class="main-content">
    <div class="top-bar">
      <button class="add-btn" onclick="openPopup()">+ Tambah Soal</button>
      <input type="text" placeholder="🔍 Cari soal..." />
    </div>

    <table>
      <thead>
        <tr>
            <th style="width: 3%;">No</th>
            <th style="width: auto;">Soal</th>
            <th style="width: 15%;">Tingkat Kesulitan</th>
            <th style="width: 15%;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($soalList as $index => $soal)
        <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ Str::limit($soal->pertanyaan, 40) }}</td>
        <td>{{ $soal->tingkat_kesulitan }}</td>
        <td>
            <button class="edit-btn" onclick="openPopup()">✏️</button>
            <form action="" method="POST" style="display:inline">
                {{-- @csrf @method('DELETE') --}}
                <button type="submit" class="delete-btn">🗑️</button>
            </form>
        </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </main>

  <!-- Popup -->
  <div id="popup" class="popup">
    <div class="popup-content">
      <div class="popup-header">
        <span>📝 Tambah / Edit Soal</span>
        <button onclick="closePopup()">✖</button>
      </div>
      <div class="popup-body">
        <!-- Tambahkan di dalam popup-body -->
        <form id="form-soal" method="POST" action="{{ route('soal.store') }}">
            @csrf
            <input type="hidden" name="jenis_soal_id" value="{{ request('jenis') }}">
            <label>Soal:</label>
            <textarea name="pertanyaan" rows="4" placeholder="Tulis soal di sini..." required></textarea>

            <label>Pilihan Jawaban:</label>
            <input type="text" name="pilihan_a" placeholder="A" required>
            <input type="text" name="pilihan_b" placeholder="B" required>
            <input type="text" name="pilihan_c" placeholder="C" required>
            <input type="text" name="pilihan_d" placeholder="D" required>
            <input type="text" name="pilihan_e" placeholder="E" required>

            <label>Jawaban Benar:</label>
            <div class="radio-group">
            @foreach (['a', 'b', 'c', 'd', 'e'] as $opt)
                <label><input type="radio" name="jawaban_benar" value="{{ $opt }}" required> {{ strtoupper($opt) }}</label>
            @endforeach
            </div>

            <label>Tingkat Kesulitan:</label>
            <div class="radio-group">
                <label><input type="radio" name="tingkat_kesulitan" value="Mudah" required> Mudah</label>
                <label><input type="radio" name="tingkat_kesulitan" value="Menengah"> Menengah</label>
                <label><input type="radio" name="tingkat_kesulitan" value="Sulit"> Sulit</label>
            </div>

            <label>Pembahasan:</label>
            <textarea name="pembahasan" rows="3" placeholder="Tulis pembahasan..."></textarea>

            <button class="save-btn" type="submit">Simpan</button>
        </form>
      </div>
    </div>
  </div>

  <script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('form-soal');
  if (!form) return;

  form.addEventListener('submit', function (e) {
    const pilihan = [
      form.querySelector('[name="pilihan_a"]').value.trim(),
      form.querySelector('[name="pilihan_b"]').value.trim(),
      form.querySelector('[name="pilihan_c"]').value.trim(),
      form.querySelector('[name="pilihan_d"]').value.trim(),
      form.querySelector('[name="pilihan_e"]').value.trim()
    ];

    const set = new Set(pilihan);

    if (set.size !== pilihan.length) {
      e.preventDefault();
      alert("Pilihan jawaban A–E tidak boleh ada yang sama!");
    }
  });
});
</script>

  <script>
    function toggleSubMenu(el) {
      const submenu = el.querySelector('.submenu');
      submenu.classList.toggle('open');
    }

    function openPopup() {
      document.getElementById('popup').style.display = 'flex';
    }

    function closePopup() {
      document.getElementById('popup').style.display = 'none';
    }
  </script>
</body>
</html>
