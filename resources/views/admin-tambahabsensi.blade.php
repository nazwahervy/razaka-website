
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tambah Absensi</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      background-color: #fdfdfd;
      min-height: 100vh;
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

    .main {
      flex: 1;
      padding: 1.5rem 2rem;
    }

    .topbar {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      gap: 1rem;
      margin-bottom: 2rem;
    }

    .topbar img {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      object-fit: cover;
    }

    .title {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 1.5rem;
    }

    .title button {
      background-color: #1E3557;
      color: white;
      border: none;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      font-size: 18px;
      cursor: pointer;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 0 8px rgba(0,0,0,0.05);
    }

    th, td {
      padding: 0.9rem 1rem;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #1E3557;
      color: white;
    }

    .btn-masuk {
      background-color: #1E3557;
      color: white;
      border: none;
      padding: 6px 16px;
      border-radius: 20px;
      font-size: 0.85rem;
      cursor: pointer;
    }

    .btn-tutup {
      background-color: red;
      color: white;
      border: none;
      padding: 6px 16px;
      border-radius: 20px;
      font-size: 0.85rem;
      cursor: pointer;
    }

    .qr-icon {
      font-size: 1.2rem;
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

  <main class="main">
    <div class="topbar">
      <span>Admin</span>
      <img src="img/ig.png" alt="Profil">
    </div>

    <div class="title">
      <button class="btn-detail">+</button>
      <h2>Tambah Absensi</h2>
    </div>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Tanggal</th>
          <th>Waktu</th>
          <th>Hadir</th>
          <th>Izin</th>
          <th>Sakit</th>
          <th>Alfa</th>
          <th>Absensi</th>
        </tr>
      </thead>
      <tbody>
      @foreach($absensiList as $index => $absen)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td>{{ \Carbon\Carbon::parse($absen->tanggal)->format('d/m/Y') }}</td>
          <td>{{ $absen->waktu_mulai }}–{{ $absen->waktu_selesai }}</td>
          <td>{{ $absen->hadir_count }}</td>
          <td>{{ $absen->izin_count }}</td>
          <td>{{ $absen->sakit_count }}</td>
          <td>{{ $absen->alfa_count }}</td>
          <td>
            <button class="btn-masuk btn-detail" data-id="{{ $absen->id }}">Detail</button>
            <span class="qr-icon" data-id="{{ $absen->id }}">📷</span>
          </td>
        </tr>
      @endforeach
    </tbody>
    </table>

<!-- Modal QR Scan -->
<div id="modalScanQR" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:#000000aa; z-index:999;">
  <div style="position:relative; width: 90%; max-width: 500px; margin: 5% auto; background: white; padding: 1rem; border-radius: 12px;">
    <h3>Scan QR Peserta</h3>
    <div id="qr-reader" style="width:100%;"></div>
    <button onclick="closeScanModal()" style="margin-top:1rem;">Tutup</button>
  </div>
</div>


    <div id="modalAbsensi" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); background:#fff; padding:2rem; border-radius:10px; box-shadow:0 0 20px rgba(0,0,0,0.3); z-index:999; width:700px; max-height:90vh; overflow:auto;">
  <form method="POST" action="{{ route('absensi.store') }}">
    @csrf
    <input type="hidden" name="paket_bimbel_id" value="{{ $paket->id }}">

    <label>Tanggal:</label>
    <input type="date" name="tanggal" required class="input">

    <label>Jam Mulai:</label>
    <input type="time" name="waktu_mulai" required class="input">

    <label>Jam Selesai:</label>
    <input type="time" name="waktu_selesai" required class="input">

    <h4 style="margin-top:1rem;">(Opsional) Tandai Kehadiran Manual:</h4>
<table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
  <thead>
    <tr>
      <th>Nama Siswa</th>
      <th style="text-align:center;">Hadir</th>
      <th style="text-align:center;">Izin</th>
      <th style="text-align:center;">Sakit</th>
      <th style="text-align:center;">Alfa</th>
    </tr>
  </thead>
  <tbody>
    @foreach($users as $user)
      <tr>
        <td>{{ $user->nama }}</td>
        <td style="text-align:center;"><input type="radio" name="kehadiran[{{ $user->id }}]" value="hadir"></td>
        <td style="text-align:center;"><input type="radio" name="kehadiran[{{ $user->id }}]" value="izin"></td>
        <td style="text-align:center;"><input type="radio" name="kehadiran[{{ $user->id }}]" value="sakit"></td>
        <td style="text-align:center;"><input type="radio" name="kehadiran[{{ $user->id }}]" value="alfa"></td>
      </tr>
    @endforeach
  </tbody>
</table>

    <button type="submit" class="btn-masuk">Simpan Absensi</button>
    <button type="button" class="btn-tutup" onclick="document.getElementById('modalAbsensi').style.display='none'">Tutup</button>
  </form>
</div>

  </main>
  <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
  let currentAbsensiId = null;
  let html5QrCode;

  document.querySelectorAll('.qr-icon').forEach(icon => {
    icon.addEventListener('click', () => {
      currentAbsensiId = icon.dataset.id;
      openScanModal();
    });
  });

  function openScanModal() {
    document.getElementById('modalScanQR').style.display = 'block';
    if (html5QrCode) {
      html5QrCode.stop().catch(() => {}).then(() => startQrScanner());
    } else {
      startQrScanner();
    }
  }

  function closeScanModal() {
    document.getElementById('modalScanQR').style.display = 'none';
    if (html5QrCode) {
      html5QrCode.stop().catch(err => console.log(err));
    }
  }

  function startQrScanner() {
    html5QrCode = new Html5Qrcode("qr-reader");
    const config = { fps: 10, qrbox: 250 };

    html5QrCode.start(
      { facingMode: "environment" },
      config,
      (decodedText, decodedResult) => {
        console.log("Hasil QR terbaca:", decodedText);
        console.log("QR Content:", decodedText);
        let parts = decodedText.split('|');
        console.log(parts);

        if (parts.length >= 4 && parts[0] === 'ABSENSI' && parts[1] === 'RAZAKA') {
          const userId = parts[2];

          if (!userId || isNaN(userId) || !currentAbsensiId) {
            alert("Data tidak lengkap atau ID tidak valid.");
            return;
          }

          fetch("/scan-absensi", {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
              "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
              data: decodedText,
              absensi_kelas_id: currentAbsensiId
            })
          })
          .then(res => res.json())
          .then(res => {
            alert(res.message);
            html5QrCode.stop().then(() => {
              closeScanModal();
              window.location.reload();
            });
          })
          .catch(err => alert("Gagal menyimpan absen: " + err));
        } else {
          alert("Format QR tidak sesuai.");
        }
      },
      errorMessage => {
        // do nothing
      }
    );
  }
</script>

  <script>
  // Supaya bisa buka modal dengan class
  document.querySelectorAll('.btn-detail').forEach(button => {
    button.addEventListener('click', () => {
      document.getElementById('modalAbsensi').style.display = 'block';
    });
  });
</script>


</body>
</html>
