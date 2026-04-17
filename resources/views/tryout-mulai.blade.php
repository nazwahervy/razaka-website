<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Try Out TWK</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }
    body {
      background-color: #f9f9f9;
      color: #1E3557;
    }
    header {
      background-color: #1E3557;
      padding: 1rem 2rem;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    nav ul {
      display: flex;
      list-style: none;
      gap: 2rem;
    }
    nav ul li a {
      color: white;
      text-decoration: none;
      font-weight: 500;
    }
    .container {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 0 1rem;
      display: flex;
      gap: 2rem;
    }
    .main-content {
      flex: 3;
      background: white;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }
    .question-header {
      margin-bottom: 1rem;
    }
    .timer {
      background: #eee;
      display: inline-block;
      padding: 0.5rem 1rem;
      border-radius: 8px;
      font-weight: bold;
      font-size: 1.2rem;
      margin: 1rem 0;
    }
    .question-box {
      margin: 1rem 0;
    }
    .question-box p {
      margin-bottom: 1rem;
    }
    .options label {
      display: block;
      margin-bottom: 0.5rem;
    }
    .btn-group {
      display: flex;
      gap: 1rem;
      margin-top: 1.5rem;
    }
    .btn {
      padding: 0.5rem 1.5rem;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
    }
    .btn-prev {
      background-color: #ccc;
    }
    .btn-next {
      background-color: #1E3557;
      color: white;
    }
    .sidebar {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    .nomor-soal {
      background: white;
      padding: 1rem;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }
    .nomor-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 0.5rem;
      margin-top: 1rem;
    }
    .nomor-grid button {
  padding: 0.5rem;
  border: 1px solid #ccc;
  border-radius: 4px;
  background: white;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.nomor-grid button:hover {
  background-color: #f0f8ff; /* biru muda saat hover */
}

.nomor-grid button.active {
  background-color: #1E3557; /* biru gelap */
  color: white;
  border-color: #1E3557;
}
.nomor-grid button.answered {
  background-color: #ddd;
  border-color: #bbb;
  color: #444;
}


    .btn-submit, .btn-cancel {
      padding: 0.75rem;
      width: 100%;
      border: none;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
    }
    .btn-submit {
      background-color: #FF7200;
      color: white;
    }
    .btn-cancel {
      background-color: #FF4F4F;
      color: white;
    }
    footer {
      margin-top: 3rem;
      background-color: #1E3557;
      color: white;
      padding: 2rem;
    }
    footer .footer-content {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 2rem;
    }
    footer h4 {
      margin-bottom: 1rem;
    }
    footer ul {
      list-style: none;
      padding: 0;
    }
    footer ul li {
      margin-bottom: 0.5rem;
    }
    footer a {
      color: white;
      text-decoration: none;
    }
    footer .copyright {
      text-align: center;
      margin-top: 2rem;
      font-size: 0.85rem;
    }
  </style>
</head>
<body>
  <header>
    <nav>
    </nav>
    <div>
      Berliana Ramadhani
    </div>
  </header>

  <div class="container">
  <!-- Kiri: Konten Utama -->
  <div class="main-content">
    <div class="question-header">
      <h2>Try Out Tes Wawasan Kebangsaan<br>{{ $tryout->nama }}</h2>
      <p>Kerjakan soal dengan jujur dan sungguh-sungguh!</p>
      <div class="timer">00:24:59</div>
    </div>

    <form id="formTryout" method="POST">
  @csrf
  <input type="hidden" name="jenis_soal_id" value="{{ $tryout->id }}">
  @foreach ($soalList as $index => $soal)
    <div class="question-box" id="soal-{{ $index }}" style="{{ $index === 0 ? '' : 'display:none;' }}">
      <strong>Soal No {{ $index + 1 }}</strong>
      <p>{{ $soal->pertanyaan }}</p>
      <div class="options">
        <label><input type="radio" name="jawaban[{{ $soal->id }}]" value="a"> A. {{ $soal->pilihan_a }}</label>
        <label><input type="radio" name="jawaban[{{ $soal->id }}]" value="b"> B. {{ $soal->pilihan_b }}</label>
        <label><input type="radio" name="jawaban[{{ $soal->id }}]" value="c"> C. {{ $soal->pilihan_c }}</label>
        <label><input type="radio" name="jawaban[{{ $soal->id }}]" value="d"> D. {{ $soal->pilihan_d }}</label>
        <label><input type="radio" name="jawaban[{{ $soal->id }}]" value="e"> E. {{ $soal->pilihan_e }}</label>
      </div>
    </div>
  @endforeach
</form>


    <div class="btn-group">
      <button class="btn btn-prev">Sebelumnya</button>
      <button class="btn btn-next">Selanjutnya</button>
    </div>
  </div>

  <!-- Kanan: Sidebar -->
  <div class="sidebar">
    <div class="nomor-soal">
      <strong>Nomor Soal</strong>
      <div class="nomor-grid">
        @foreach ($soalList as $i => $s)
  <button onclick="tampilkanSoal({{ $i }})">{{ $i + 1 }}</button>
@endforeach
      </div>
    </div>
    <button class="btn-submit" onclick="document.getElementById('popupHasil').style.display='block'">Selesai</button>
    <button class="btn-cancel">Batal</button>
  </div>
</div>
<!-- Modal -->
<div id="popupHasil" style="display:none; position:fixed; top:10%; left:50%; transform:translateX(-50%); background:white; padding:2rem; border-radius:20px; box-shadow:0 5px 20px rgba(0,0,0,0.2); text-align:center; z-index:999;">
  <button onclick="document.getElementById('popupHasil').style.display='none'" style="position:absolute; top:10px; right:20px;">✖</button>
  <h2 id="namaPeserta"></h2>
  <p id="judulTryout" style="font-weight: 600;"></p>
  <p style="background: #d6def1; padding: 4px 10px; border-radius: 8px;"><em>min: 65</em></p>
  <h1 id="nilaiSkor" style="font-size: 4rem; margin: 1rem 0;"></h1>
  <div style="display:flex; justify-content:space-around; font-size:1.2rem;">
    <span style="color:green;">Benar: <span id="benarHasil"></span></span>
    <span style="color:red;">Salah: <span id="salahHasil"></span></span>
    <span style="color:gray;">Kosong: <span id="kosongHasil"></span></span>
  </div>
  <button onclick="window.location.href='/dash-peserta'" style="margin-top:2rem; background:#FF7200; color:white; padding:0.75rem 2rem; border:none; border-radius:10px; font-size:1rem;">Lihat Pembahasan</button>
  {{-- <button onclick="window.location.href='/tryout/pembahasan/{{ $jenisSoalId ?? 0 }}'" style="margin-top:2rem; background:#FF7200; color:white; padding:0.75rem 2rem; border:none; border-radius:10px; font-size:1rem;">Lihat Pembahasan</button> --}}
</div>

<script>
document.querySelector('.btn-submit').addEventListener('click', function(e) {
  e.preventDefault();

  const form = document.getElementById('formTryout');
  const formData = new FormData(form);

  fetch("{{ route('tryout.selesai') }}", {
    method: "POST",
    body: formData,
    headers: {
      "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
    }
  })
  .then(response => response.json())
  .then(data => {
    document.getElementById('popupHasil').style.display = 'block';
    document.getElementById('namaPeserta').innerText = data.nama_user;
    document.getElementById('judulTryout').innerText = 'Hasil ' + data.judul_tryout;
    document.getElementById('nilaiSkor').innerText = data.skor;
    document.getElementById('benarHasil').innerText = data.benar;
    document.getElementById('salahHasil').innerText = data.salah;
    document.getElementById('kosongHasil').innerText = data.kosong;
  });
});
</script>

<script>
  function tampilkanSoal(index) {
    const soalBoxes = document.querySelectorAll('.question-box');
    soalBoxes.forEach((box, i) => {
      box.style.display = i === index ? 'block' : 'none';
    });

    // Tambah: ubah warna tombol aktif
    const tombolList = document.querySelectorAll('.nomor-grid button');
    tombolList.forEach((btn, i) => {
      if (i === index) {
        btn.classList.add('active');
      } else {
        btn.classList.remove('active');
      }
    });
  }

  // Aktifkan default soal pertama
  document.addEventListener('DOMContentLoaded', () => {
    tampilkanSoal(0); // tampilkan soal pertama & tandai tombol pertama
  });
</script>

<script>
  function tampilkanSoal(index) {
    const soalBoxes = document.querySelectorAll('.question-box');
    soalBoxes.forEach((box, i) => {
      box.style.display = i === index ? 'block' : 'none';
    });

    const tombolList = document.querySelectorAll('.nomor-grid button');
    tombolList.forEach((btn, i) => {
      if (i === index) {
        btn.classList.add('active');
      } else {
        btn.classList.remove('active');
      }
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    tampilkanSoal(0);

    // Deteksi jawaban
    const radioInputs = document.querySelectorAll('input[type="radio"]');
    radioInputs.forEach(input => {
      input.addEventListener('change', () => {
        const soalId = input.name.match(/\d+/)[0]; // Ambil ID soal
        const soalIndex = [...document.querySelectorAll('.question-box')].findIndex(box => box.innerHTML.includes(`jawaban[${soalId}]`));

        const btn = document.querySelectorAll('.nomor-grid button')[soalIndex];
        if (btn) {
          btn.classList.add('answered');
        }
      });
    });
  });
</script>


  <footer>
    <div class="footer-content">
      <div>
        <img src="logo-razaka.png" alt="Razaka Logo" style="width: 60px; margin-bottom: 1rem;">
        <h4>Razaka Academy</h4>
        <p>razakaacademy@gmail.com<br>Jl. Hibah Ibrahim, Kota Jambi<br>+62 8123-456-789</p>
      </div>
      <div>
        <h4>Layanan</h4>
        <ul>
          <li><a href="#">Bimbel CPNS</a></li>
          <li><a href="#">Bimbel PPPK</a></li>
          <li><a href="#">Bimbel POLRI</a></li>
        </ul>
      </div>
      <div>
        <h4>Halaman</h4>
        <ul>
          <li><a href="#">Kebijakan Privasi</a></li>
          <li><a href="#">Syarat dan Ketentuan</a></li>
          <li><a href="#">Testimoni</a></li>
        </ul>
      </div>
    </div>
    <div class="copyright">
      &copy; Copyright 2025, All Reserved by Razaka Academy
    </div>
  </footer>
</body>
</html>