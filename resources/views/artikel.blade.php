<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Artikel - Inaklug</title>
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
      background-color: #fff;
      color: #333;
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* ================= NAVBAR ================= */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 70px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: linear-gradient(90deg, #4a1760, #2f73c0);
      padding: 0 60px;
      color: white;
      z-index: 1000;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 22px;
      font-weight: 700;
      color: white;
    }

    .logo img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
    }

    .nav-center {
      flex: 1;
      display: flex;
      justify-content: center;
      gap: 35px;
      transition: all 0.3s ease;
    }

    .nav-center a {
      color: #ffffff;
      text-decoration: none;
      font-weight: 500;
      position: relative;
      transition: color 0.3s;
    }

    .nav-center a:hover {
      color: #dcdcdc;
    }

    .nav-center a.active::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -6px;
      width: 100%;
      height: 2px;
      background-color: #ffffff;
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
      background: rgba(255, 255, 255, 0.15);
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
      color: rgba(255, 255, 255, 0.7);
    }

    .btn-primary {
      background: #114b89;
      color: #ffffff;
      padding: 8px 20px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: 700;
      transition: 0.3s;
      border: none;
      white-space: nowrap;
    }

    .btn-primary:hover {
      background: #0d3d73;
    }

    .menu-toggle {
      display: none;
      font-size: 24px;
      cursor: pointer;
    }

    /* ================= HERO ================= */
    .hero {
      position: relative;
      background: url('{{ asset('images/images/pexels-photo-3184296.jpeg') }}') center/cover no-repeat;
      height: 350px;
      display: flex;
      align-items: flex-end;
      color: #fff;
      margin-top: 70px;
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
      z-index: 1;
    }

    .hero-text {
      position: relative;
      padding: 40px 120px;
      z-index: 2;
    }

    .hero-text span {
      display: block;
      font-size: 14px;
      letter-spacing: 1px;
      margin-bottom: 5px;
      text-transform: uppercase;
    }

    .hero-text h1 {
      font-size: 24px;
      max-width: 600px;
      font-weight: 700;
    }

    /* ================= ARTIKEL UTAMA ================= */
    .artikel-utama {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 20px;
      padding: 40px 70px;
    }

    .artikel-card {
      border: 1px solid #ddd;
      border-radius: 10px;
      overflow: hidden;
      transition: 0.3s ease;
    }

    .artikel-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .artikel-card img {
      width: 100%;
      height: 280px;
      object-fit: cover;
    }

    .artikel-card p {
      padding: 15px;
      font-weight: 500;
      color: #333;
    }

    /* ================= MITRA ================= */
    .mitra {
      padding: 40px 20px 60px 20px;
      text-align: center;
    }

    .mitra h2 {
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 30px;
      text-transform: uppercase;
    }

    .list-artikel {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 25px;
    }

    .artikel-item {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 20px;
      background: #fff;
      border-radius: 12px;
      padding: 10px 20px;
      max-width: 700px;
      width: 100%;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .artikel-item img {
      width: 200px;
      height: 120px;
      border-radius: 10px;
      object-fit: cover;
      flex-shrink: 0;
    }

    .artikel-item .info {
      text-align: left;
      max-width: 450px;
    }

    .artikel-item .info h3 {
      font-size: 15px;
      color: #333;
      margin-bottom: 5px;
      line-height: 1.4;
    }

    .artikel-item .info span {
      font-size: 12px;
      color: #777;
    }

    /* ================= PAGINATION ================= */
    .pagination {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 14px;
      margin: 60px 0;
    }

    .pagination a {
      display: flex;
      justify-content: center;
      align-items: center;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background-color: #f2f2f2;
      color: #555;
      text-decoration: none;
      font-weight: 500;
      font-size: 16px;
      transition: all 0.3s ease;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .pagination a.active {
      background: linear-gradient(135deg, #5b1b6d, #4a90e2);
      color: #fff;
      font-weight: 700;
    }

    .pagination a:hover:not(.active):not(.arrow) {
      background-color: #e6e6e6;
    }

    .pagination .arrow {
      background: none;
      width: auto;
      height: auto;
      font-size: 22px;
      font-weight: 700;
      color: #777;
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

    .btn-group {
      margin-top: 20px;
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    .btn-gradient-oval {
      background: linear-gradient(90deg, #4a1760, #2f73c0);
      color: #fff;
      padding: 10px 24px;
      border-radius: 25px;
      font-weight: 700;
      text-decoration: none;
      transition: 0.3s;
      border: none;
      cursor: pointer;
    }

    .btn-gradient-oval:hover {
      opacity: 0.9;
      transform: translateY(-2px);
    }

    .footer-bottom {
      background: linear-gradient(to right, #5b2c83, #3b91cf);
      color: white;
      text-align: center;
      padding: 8px 0;
      font-size: 13px;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 992px) {
      .navbar {
        padding: 10px 30px;
      }

      .menu-toggle {
        display: block;
        color: white;
      }

      .nav-center {
        position: absolute;
        top: 70px;
        left: 0;
        width: 100%;
        background: linear-gradient(90deg, #4a1760, #2f73c0);
        flex-direction: column;
        align-items: center;
        gap: 20px;
        padding: 20px 0;
        display: none;
      }

      .nav-center.show {
        display: flex;
      }

      .nav-right {
        display: none;
      }

      .hero-text {
        padding: 40px;
      }

      .artikel-item {
        flex-direction: column;
        text-align: center;
      }

      .artikel-item img {
        width: 100%;
        height: auto;
      }
    }

    @media (max-width: 576px) {
      .navbar {
        padding: 10px 20px;
      }

      .logo img {
        width: 35px;
        height: 35px;
      }

      .hero-text {
        padding: 20px;
      }

      .hero-text h1 {
        font-size: 18px;
      }

      .artikel-utama {
        padding: 20px;
      }

      .artikel-item {
        padding: 15px;
      }

      .artikel-item .info h3 {
        font-size: 13px;
      }

      .pagination a {
        width: 35px;
        height: 35px;
        font-size: 14px;
      }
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

    <div class="menu-toggle" id="menu-toggle">
      <i class="fas fa-bars"></i>
    </div>

    <div class="nav-center" id="nav-menu">
      <a href="{{ url('/') }}">Home</a>
      <a href="{{ url('/tentang') }}">Tentang Kami</a>
      <a href="{{ url('/layanan') }}">Layanan Kami</a>
      <a href="{{ url('/artikel') }}" class="active">Artikel</a>
      <a href="{{ url('/hubungi') }}">Hubungi Kami</a>
    </div>

    <div class="nav-right">
      <div class="search-box">
        <input type="text" placeholder="Ketik Pencarian...">
      </div>
      <a href="#" class="btn-primary">DAFTAR ON-LINE</a>
    </div>
  </div>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-text">
      <span>TIPS</span>
      <h1>Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</h1>
    </div>
  </section>

  <!-- ARTIKEL UTAMA -->
  <section class="artikel-utama">
    <div class="artikel-card">
      <img src="{{ asset('images/images/korona.png') }}" alt="artikel1">
      <p>Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</p>
    </div>
    <div class="artikel-card">
      <img src="{{ asset('images/images/htw.png') }}" alt="artikel2">
      <p>Langkah-Langkah Persiapan Sebelum Mendaftar Beasiswa ke Luar Negeri</p>
    </div>
  </section>

  <!-- MITRA -->
  <section class="mitra">
    <h2>Mitra Kami</h2>
    <div class="list-artikel">
      <div class="artikel-item">
        <img src="{{ asset('images/images/artikel1.jpg') }}" alt="mitra1">
        <div class="info">
          <h3>Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</h3>
          <span>Selasa, 18 Feb 2020 12:01 WIB</span>
        </div>
      </div>

      <div class="artikel-item">
        <img src="{{ asset('images/images/artikel2.jpg') }}" alt="mitra2">
        <div class="info">
          <h3>Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</h3>
          <span>Selasa, 18 Feb 2020 12:01 WIB</span>
        </div>
      </div>

      <div class="artikel-item">
        <img src="{{ asset('images/images/artikel3.jpg') }}" alt="mitra3">
        <div class="info">
          <h3>Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</h3>
          <span>Selasa, 18 Feb 2020 12:01 WIB</span>
        </div>
      </div>
    </div>
  </section>

  <!-- PAGINATION -->
  <div class="pagination">
    <a href="#" class="arrow">&lt;</a>
    <a href="#" class="active">1</a>
    <a href="#">2</a>
    <a href="#">3</a>
    <a href="#">4</a>
    <a href="#">5</a>
    <a href="#" class="arrow">&gt;</a>
  </div>

  <!-- FOOTER -->
  <footer class="footer-top">
    <h3>HUBUNGI KAMI</h3>
    <p>
      <strong>KANTOR PUSAT</strong>
      Gedung Ir. H. M. M. Suseno - Jl. R.P. Soeroso No.6, Menteng, Jakarta Pusat<br>
      Phone: 085286754052<br>
    </p>

    <div class="btn-group">
      <a href="https://www.google.com/maps/place/Jl.+R.P+Soeroso+No.6,+Menteng,+Jakarta+Pusat"
         target="_blank"
         class="btn-gradient-oval">LOKASI KAMI</a>

      <a href="{{ url('/hubungi') }}" class="btn-gradient-oval">KIRIM PESAN</a>
    </div>
  </footer>

  <footer class="footer-bottom">
    <p>copyright © 2020 - Inaklug Indonesia | Hak cipta dilindungi undang-undang.</p>
  </footer>

  <script>
    const menuToggle = document.getElementById("menu-toggle");
    const navMenu = document.getElementById("nav-menu");

    menuToggle.addEventListener("click", () => {
      navMenu.classList.toggle("show");
    });
  </script>

</body>
</html>