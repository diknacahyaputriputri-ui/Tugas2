<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Tentang Kami - Inaklug</title>

  <!-- Font & CSS -->
  <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <style>
    body {
      font-family: 'Ubuntu', sans-serif;
      margin: 0;
      color: #333;
      background: #fff;
    }

  /* ===== HERO SECTION (GAMBAR GEDUNG + TULISAN) ===== */
  .hero-about {
     position: relative;
     width: 100%;
     height: 60vh;
     background: url('{{ asset('images/images/studytour.png') }}') center/cover no-repeat;
     display: flex;
     align-items: center;
     justify-content: center;
     overflow: hidden;
     }

  /* Gradasi overlay */
 .hero-about::before {
    content: "";
     position: absolute;
     top: 0; left: 0;
     width: 100%; height: 100%;
     background: linear-gradient(90deg, rgba(91,27,109,0.8), rgba(74,144,226,0.4));
     z-index: 1;
     }

  /* Tulisan di pojok kiri bawah */
  .hero-bottom-left {
    position: absolute;
     bottom: 20px;   /* lebih rendah */
     left: 30px;     /* agak ke kiri */
     z-index: 2;
    }


  .hero-bottom-left h2 {
      color: #fff;
      font-size: 28px;
      font-weight: 600;
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    /* ===== PROFIL ===== */
    .profil-section {
      padding: 100px 80px 60px;
      max-width: 1200px;
      margin: 0 auto;
      text-align: left;
    }

    .profil-section h2 {
      color: #333;
      margin-bottom: 30px;
      font-weight: 700;
    }

    .profil-section p {
      max-width: 900px;
      margin: 0 auto 50px;
      line-height: 1.8;
      color: #555;
    }

    .profil-images {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 60px;
    }

    .profil-images img {
      width: 48%;
      border-radius: 10px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }

    /* ===== VISI & MISI ===== */
    .visi-misi {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 40px;
      text-align: left;
      margin-bottom: 60px;
    }

    .visi, .misi {
      flex: 1;
      min-width: 300px;
      background: #f8f8f8;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.05);
    }

    .visi h3, .misi h3 {
      color: #2f73c0;
      margin-bottom: 15px;
    }

    /* ===== LAYANAN KAMI ===== */
    .layanan-section {
      text-align: left;
      padding: 60px 20px;
    }

    .btn-outline-oval {
      background: none;
      border: 2px solid transparent;
      border-image: linear-gradient(90deg, #5b1b6d, #4a90e2);
      border-image-slice: 1;
      color: #2f73c0;
      font-size: 16px;
      font-weight: 500;
      padding: 14px 50px;
      border-radius: 50px;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-outline-oval:hover {
      background: linear-gradient(90deg, #5b1b6d, #4a90e2);
      color: #fff;
    }

    /* ===== HUBUNGI KAMI ===== */
    .hubungi-section {
      text-align: center;
      padding: 60px 20px 80px;
    }

    .hubungi-section h2 {
      font-size: 26px;
      color: #444;
      margin-bottom: 10px;
    }

    .hubungi-section h3 {
      font-size: 18px;
      color: #555;
      margin-bottom: 20px;
      font-weight: 500;
    }

    .hubungi-section p {
      color: #555;
      font-size: 15px;
      line-height: 1.8;
      margin-bottom: 40px;
    }

    .btn-group {
      display: flex;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
    }

    .btn-gradient-oval {
      background: linear-gradient(90deg, #5b1b6d, #4a90e2);
      border: none;
      color: #fff;
      font-size: 16px;
      font-weight: 500;
      padding: 14px 50px;
      border-radius: 50px;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-gradient-oval:hover {opacity: 0.85;}

    .footer {
      background: linear-gradient(90deg, #4a1760, #2f73c0);
      color: #fff;
      text-align: center;
      padding: 20px 0;
      font-size: 14px;
      margin-top: 80px;
    }

    @media (max-width: 768px) {
      .hero-content h1 { font-size: 28px; }
      .profil-section { padding: 80px 30px 40px; }
      .profil-images img { width: 100%; }
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <div class="navbar">
  <div class="logo">
  <img src="{{ asset('images/images/inaklug.png') }}" alt="Logo Inaklug">
  <span>Inaklug</span>
  </div>
    
    <div class="nav-center">
      <a href="{{ url('/') }}">Home</a>
      <a href="{{ url('/tentang') }}" class="active">Tentang Kami</a>
      <a href="{{ url('/layanan') }}">Layanan Kami</a>
      <a href="{{ url('/artikel') }}">Artikel</a>
      <a href="{{ url('/hubungi') }}">Hubungi Kami</a>
    </div>
    <div class="nav-right">
      <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Ketik pencarian">
      </div>
      <a href="#" class="btn-primary">DAFTAR ON-LINE</a>
    </div>
  </div>

  <!-- HERO SLIDE -->
<section class="hero-about">
  <div class="hero-content"></div>

  <!-- Tulisan di dalam gambar pojok kiri bawah -->
  <div class="hero-bottom-left">
    <h2>Tentang Kami</h2>
  </div>
</section>

  <!-- PROFIL -->
  <section class="profil-section">
    <h2>PROFIL</h2>
    <p>Didirikan pada tahun 2018, INAKLUG telah menjadi pionir dalam layanan konsultasi pendidikan internasional di Indonesia. Kami berkomitmen membantu generasi muda Indonesia mewujudkan impian studi dan karier di luar negeri.</p>

    <div class="profil-images">
      <img src="{{ asset('images/images/visi.png') }}" alt="Siswa berdiskusi">
      <img src="{{ asset('images/images/misi.png') }}" alt="Mahasiswa belajar VR">
    </div>

    <div class="visi-misi">
      <div class="visi">
        <h3>VISI</h3>
        <p>Membangun sumber daya manusia Indonesia yang berdaya saing tinggi, tangguh secara internasional, dan memiliki karakter kepemimpinan yang profesional di era globalisasi.</p>
      </div>
      <div class="misi">
        <h3>MISI</h3>
        <p>Memfasilitasi siswa Indonesia menempuh pendidikan di lebih dari 25 negara maju dunia dengan layanan profesional serta memberikan konsultasi komprehensif dalam aspek sosial, budaya, dan pendidikan.</p>
      </div>
    </div>
  </section>

  <!-- LAYANAN -->
  <section class="layanan-section" id="layanan">
  <div class="btn-group">
    <button class="btn-outline-oval">LAYANAN KAMI</button>
  </section>

  <!-- HUBUNGI KAMI -->
  <section class="hubungi-section" id="hubungi">
    <h2>HUBUNGI KAMI</h2>
    <h3>KANTOR PUSAT</h3>
    <p>
      Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat<br>
      Phone : (+62 21) 398 38706 - Fax: (+62 21) 316 1701<br>
    </p>
    <div class="btn-group">
      <button class="btn-gradient-oval">LOKASI KAMI</button>
      <button class="btn-gradient-oval">KIRIM PESAN</button>
    </div>
  </section>

  <footer class="footer">
    <p>copyright @ 2020 - Inaklug Indonesia | Hak cipta dilindungi undang-udang.</p>
  </footer>

</body>
</html>