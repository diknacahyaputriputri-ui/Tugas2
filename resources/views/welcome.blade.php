<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Inaklug - Home</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;700&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <!-- NAVBAR -->
  <div class="navbar">
    <div class="logo">
      <img src="{{ asset('images/images/inaklug.png') }}" alt="Logo Inaklug">
      <span>Inaklug</span>
    </div>

    <div class="nav-center">
      <a href="{{ url('/') }}" class="active">Home</a>
      <a href="{{ url('/tentang') }}">Tentang Kami</a>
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

  <!-- HERO -->
  <section id="home" class="hero">
    <img class="hero-img" src="{{ asset('images/images/picgedung.png') }}" alt="hero">
    <div class="hero-overlay">
      <div class="hero-card">
        <div class="hero-left-border"></div>
        <div class="hero-text">
          <h1>INGIN KULIAH DAN BERKARIR<br>DI LUAR NEGERI ?</h1>
        </div>
        <a href="#layanan" class="hero-cta">SELENGKAPNYA ▾</a>
      </div>
    </div>
  </section>

  <!-- TENTANG KAMI -->
  <section class="tentang">
    <h2>TENTANG KAMI</h2>
    <p>
      INAKLUG adalah Konsultan Pendidikan Internasional di Indonesia yang sudah 
      memberangkatkan lebih dari 3000 mahasiswa Indonesia yang ingin kuliah, 
      perjalanan wisata dan berkarir di negara maju di dunia.
    </p>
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

  <!-- MITRA -->
  <section class="section mitra">
    <h3 class="section-title">MITRA KAMI</h3>
    <div class="partners">
      <div class="partner-card"><img src="{{ asset('images/images/aviation.jpg') }}" alt="Inaklug"></div>
      <div class="partner-card"><img src="{{ asset('images/images/adrew.png') }}" alt="HTW"></div>
      <div class="partner-card"><img src="{{ asset('images/images/htw.png') }}" alt="Gates Cambridge"></div>
      <div class="partner-card"><img src="{{ asset('images/images/studygroup.png') }}" alt="Partner"></div>
    </div>
  </section>

  <!-- CTA BANNER -->
  <section class="section cta">
    <div class="cta-inner">
      <div class="cta-text">
        <h3>GRATIS KONSELING STUDI DI LUAR NEGERI !!!</h3>
        <p>Konsultasi seputar kuliah / bekerja di Luar Negeri</p>
      </div>
      <a class="cta-btn" href="#hubungi">MULAI KONSULTASI ▾</a>
    </div>
  </section>

  <!-- ARTIKEL -->
  <section id="artikel" class="section artikel">
    <h2 class="section-title">Artikel Terbaru</h2>
    <div class="article-grid">
      <article class="article-card">
        <img src="{{ asset('images/images/studijerman.png') }}" alt="">
        <h4>5 Fakta yang Harus Kamu Ketahui Sebelum Studi ke Jerman</h4>
      </article>
      <article class="article-card">
        <img src="{{ asset('images/images/korona.png') }}" alt="">
        <h4>Uni Eropa Menghadapi Virus Korona</h4>
      </article>
      <article class="article-card">
        <img src="{{ asset('images/images/bahasajerman.png') }}" alt="">
        <h4>Belajar Bahasa Jerman Bersama Goethe Institut</h4>
      </article>
      <article class="article-card">
        <img src="{{ asset('images/images/gatescambride.png') }}" alt="">
        <h4>Apa Itu Gates Cambridge? Yuk Cari Tahu</h4>
      </article>
    </div>
    <div class="lihat-lainnya">
      <a href="#" class="btn-lainnya">ARTIKEL LAINNYA</a>
    </div>
  </section>

  <!-- HUBUNGI KAMI -->
  <section class="hubungi-section" id="hubungi">
    <style>
      .hubungi-section {
        text-align: center;
        padding: 80px 20px;
        font-family: 'Ubuntu', sans-serif;
        background: #fff;
      }
      .hubungi-section h2 {
        font-size: 2.2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 10px;
      }
      .hubungi-section h3 {
        font-size: 1.4rem;
        font-weight: 500;
        color: #000;
        margin-bottom: 25px;
      }
      .hubungi-section p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #000;
        margin-bottom: 50px;
      }
      .btn-group {
        display: flex;
        justify-content: center;
        gap: 40px;
        flex-wrap: wrap;
      }
      .btn-gradient-oval {
        background: linear-gradient(to right, #601880, #2b68c0);
        border: none;
        color: #fff;
        padding: 16px 40px;
        border-radius: 50px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s ease;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
      }
      .btn-gradient-oval:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
      }
    </style>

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
   <p>copyright @ 2020 - Inaklug Indonesia | Hak cipta dilindungi undang-undang.</p>
</footer>

</body>
</html>