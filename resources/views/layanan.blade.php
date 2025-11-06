<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Layanan Kami - Inaklug</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

  <!-- Font & CSS -->
  <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;700&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Ubuntu', sans-serif;
    }

    body {
      color: #333;
      background: #fff;
      line-height: 1.6;
    }

    /* ================= NAVBAR ================= */
    .navbar {
      position: fixed;
      top: 0; left: 0;
      width: 100%;
      height: 70px;
      background: linear-gradient(90deg, #4a1760, #2f73c0);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 60px;
      color: #fff;
      z-index: 1000;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 22px;
      font-weight: 700;
    }

    .logo img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
    }

    .nav-center {
      flex: 1;
      display: flex;
      justify-content: center;
      gap: 35px;
    }

    .nav-center a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      position: relative;
      transition: 0.3s;
    }

    .nav-center a:hover { color: #dcdcdc; }

    .nav-center a.active::after {
      content: "";
      position: absolute;
      bottom: -6px;
      left: 0;
      width: 100%;
      height: 2px;
      background: white;
      border-radius: 10px;
    }

    .nav-right {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .search-box {
      display: flex;
      align-items: center;
      background: rgba(255,255,255,0.15);
      border-radius: 20px;
      padding: 5px 10px;
    }

    .search-box input {
      background: transparent;
      border: none;
      outline: none;
      color: white;
      font-size: 14px;
      padding: 4px 8px;
      width: 150px;
    }

    .search-box input::placeholder {
      color: rgba(255,255,255,0.7);
    }

    .btn-primary {
      background: #114b89;
      color: #fff;
      padding: 8px 20px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: 700;
      border: none;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background: #0d3d73;
    }

    /* ================= HERO ================= */
    .hero-about {
      position: relative;
      width: 100%;
      height: 60vh;
      background: url('{{ asset('images/images/gatescambride.png') }}') center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      margin-top: 70px;
    }

    .hero-bottom-left {
    position: absolute;
     bottom: 20px;   /* lebih rendah */
     left: 30px;     /* agak ke kiri */
     z-index: 2;
    }

    .hero::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(to right, 
        rgba(74, 23, 96, 0.85) 0%,
        rgba(74, 23, 96, 0.5) 25%,
        rgba(74, 23, 96, 0.2) 45%,
        rgba(74, 23, 96, 0) 60%
      );
      z-index: 1;
}

    .hero-about h1 {
      position: relative;
      color: #fff;
      font-size: 36px;
      font-weight: 700;
      z-index: 2;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    /* ================= LAYANAN ================= */
    .services-section {
      padding: 80px 80px 60px;
      text-align: center;
      max-width: 1200px;
      margin: 0 auto;
    }

    .services-title {
      color: #333;
      font-weight: 700;
      margin-bottom: 50px;
      font-size: 28px;
      text-transform: uppercase;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }

    .card {
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card img {
      width: 100%;
      height: 240px;
      object-fit: cover;
      display: block;
      transition: transform 0.3s ease;
    }

    .card:hover img {
      transform: scale(1.05);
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
      z-index: 1;
    }

    .card h3 {
      position: absolute;
      bottom: 20px;
      left: 20px;
      color: #fff;
      font-size: 18px;
      font-weight: 600;
      z-index: 2;
      text-shadow: 0 2px 5px rgba(0,0,0,0.4);
    }

    /* ================= HUBUNGI KAMI ================= */
    .hubungi-section {
      text-align: center;
      padding: 80px 20px;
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

    .btn-gradient-oval:hover {
      opacity: 0.85;
    }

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
      <a href="{{ url('/tentang') }}">Tentang Kami</a>
      <a href="{{ url('/layanan') }}" class="active">Layanan Kami</a>
      <a href="{{ url('/artikel') }}">Artikel</a>
      <a href="{{ url('/hubungi') }}">Hubungi Kami</a>
    </div>

    <div class="nav-right">
      <div class="search-box">
        <input type="text" placeholder="Ketik pencarian...">
      </div>
      <a href="#" class="btn-primary">DAFTAR ON-LINE</a>
    </div>
  </div>

  <!-- HERO -->
  <section class="hero-about">
    <div class="overlay-layanan">
    <div class="hero-bottom-left">
    <h1>Layanan Kami</h1>
    </div>
    </div>
  </section>

  <!-- LAYANAN KAMI -->
  <section class="services-section">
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
        <h3>{{ $item['title'] }}</h3>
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
      Phone : (+62 21) 398 38706<br>
    </p>
    <div class="btn-group">
      <button class="btn-gradient-oval">LOKASI KAMI</button>
      <button class="btn-gradient-oval">KIRIM PESAN</button>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer-bottom">
    <p>copyright © 2020 - Inaklug Indonesia | Hak cipta dilindungi undang-undang.</p>
  </footer>

</body>
</html>