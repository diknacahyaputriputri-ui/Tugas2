<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Layanan Kami - Inaklug</title>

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
      background: url('{{ asset('images/images/gatescambride.png') }}') center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    /* Gradasi Ungu */
    .hero-about::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: linear-gradient(90deg, rgba(91,27,109,0.8), rgba(74,144,226,0.4));
      z-index: 1;
    }

    /* Tentang Kami di pojok kiri bawah */
    .tentang-kami {
       position: absolute;
       bottom: 10px;
       left: 50px;
    }

    .tentang-kami a {
       color: white;
       text-decoration: none;
       font-weight: 500;
       font-size: 14px;
    }

    .tentang-kami a:hover {
       color: #ffda79;
    }

    /* LAYANAN KAMI */
    .services-section {
      padding: 100px 80px 60px;
      text-align: center;
      max-width: 1200px;
      margin: 0 auto;
    }

    .services-title {
      color: #333;
      font-weight: 700;
      margin-bottom: 60px;
      font-size: 32px;
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      justify-items: center;
    }

    .service-card {
      position: relative;
      overflow: hidden;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
    }

    .service-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      display: block;
      transition: transform 0.4s ease;
    }

    .service-card:hover img {
      transform: scale(1.08);
    }

    .overlay-layanan {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to right,
        rgba(70, 7, 78, 0.9) 0%,
        rgba(70, 7, 78, 0.5) 40%,
        rgba(70, 7, 78, 0.2) 70%,
        transparent 100%
    );
    z-index: 0;
    }

    .service-card:hover .overlay {
      background: rgba(75, 0, 130, 0.65);
    }

    .service-card p {
      position: absolute;
      bottom: 15px;
      left: 0;
      right: 0;
      color: #fff;
      font-weight: 600;
      font-size: 18px;
      margin: 0;
      text-shadow: 0 2px 5px rgba(0,0,0,0.4);
      z-index: 2;
    }

    /* HUBUNGI KAMI */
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

    .btn-outline-oval {
      background: none;
      border: 2px solid transparent;
      border-image: linear-gradient(90deg, #5b1b6d, #4a90e2);
      border-image-slice: 1;
      color: #5b1b6d;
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
      <a href="{{ url('/tentang') }}">Tentang Kami</a>
      <a href="{{ url('/layanan') }}" class="active">Layanan Kami</a>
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
    <div class="hero-content">
    </div>
  </section>

  <!-- LAYANAN KAMI -->
<section id="layanan" class="section layanan">
  <h2 class="section-title">Layanan Kami</h2>

  <div class="cards">
    @php
      $layanan = [
        ['img'=>'bachelor.png','title'=>'Studi S1 - Bachelor'],
        ['img'=>'master.png','title'=>'Studi S2 - Master'],
        ['img'=>'phd.jpg','title'=>'Studi S3 - Ph.D'],
        ['img'=>'kursus.png','title'=>'Kursus Bahasa Asing'],
        ['img'=>'studytour.png','title'=>'Study Tour'],
        ['img'=>'ausbildung.jpg','title'=>'Ausbildung']
      ];
    @endphp

    @foreach($layanan as $item)
    <article class="card">
      <img src="{{ asset('images/images/'.$item['img']) }}" alt="{{ $item['title'] }}">
      <div class="overlay-layanan"></div>
      <div class="left-line"></div>
      <h3 class="card-title">{{ $item['title'] }}</h3>
    </article>
    @endforeach
  </div>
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