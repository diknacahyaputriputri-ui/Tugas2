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

/* Gradasi overlay — ungu ke biru lembut transparan */
.hero-about::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(
    to right,
    rgba(74, 23, 96, 0.85) 0%,
    rgba(74, 23, 96, 0.5) 25%,
    rgba(74, 23, 96, 0.2) 45%,
    rgba(74, 23, 96, 0) 60%
  );
  z-index: 1;
}

/* Tulisan di pojok kiri bawah */
.hero-bottom-left {
  position: absolute;
  bottom: 20px;
  left: 30px;
  z-index: 2;
}

.hero-bottom-left h2 {
  color: #fff;
  font-size: 28px;
  font-weight: 600;
  letter-spacing: 1px;
  text-transform: uppercase;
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

    /* ================= FOOTER ================= */
    .footer-top {
    background: #f9f9f9;
    text-align: center;
    padding: 40px 20px;
    border-top: 1px solid #ddd;
     }

    .footer-top h3 {
     font-size: 16px;
     margin-bottom: 10px;
     color: #333;
     letter-spacing: 1px;   
     }

    .footer-top p {
     font-size: 14px;
     color: #666;
     line-height: 1.5;
     }

    .footer-top strong {
     display: block;
     margin-top: 10px;
     font-weight: 700;
     color: #000;
     }

    .footer-bottom {
     background: linear-gradient(to right, #5b2c83, #3b91cf);
     color: white;
     text-align: center;
     padding: 8px 0;
     font-size: 13px;
     font-family: 'Ubuntu', sans-serif;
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
    <p>Didirikan pada tahun 2018, ini membuktikan bahwa INAKLUG merupakan konsultan pendidikan internasional yang berpengalaman, terbesar, terpercaya, dan juga memiliki jam terbang tinggi untuk melayani para anak-anak muda Indonesia untuk menuntut ilmu di berbagai negara maju dunia.</p>
    <div class="profil-images">
      <img src="{{ asset('images/images/visi.png') }}" alt="Siswa berdiskusi">
      <img src="{{ asset('images/images/misi.png') }}" alt="Mahasiswa belajar VR">
    </div>

    <div class="visi-misi">
      <div class="visi">
        <h3>VISI</h3>
        <p>Membangun Sumber Daya Indonesia yang mempunyai daya saing tinggi, tangguh secara internasional untuk menghadapi persaingan di era globalisasi serta membangun karakter pemimpin Indonesia masa depan yang tangguh, mandiri, dan profesional.</p>
      </div>
      <div class="misi">
        <h3>MISI</h3>
        <p>Membangun Sumber Daya Indonesia yang mempunyai daya saing tinggi, tangguh secara internasional untuk menghadapi persaingan di era globalisasi serta membangun karakter pemimpin Indonesia masa depan yang tangguh, mandiri, dan profesional.</p>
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
      Phone : (+62 21) 398 38706<br>
    </p>
    <div class="btn-group">
      <button class="btn-gradient-oval">LOKASI KAMI</button>
      <button class="btn-gradient-oval">KIRIM PESAN</button>
    </div>
  </section>

  <footer class="footer-bottom">
  <p>copyright @ 2020 - Inaklug Indonesia | Hak cipta dilindungi undang-undang.</p>
</footer>

</body>
</html>