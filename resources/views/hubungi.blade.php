<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hubungi Kami - Inaklug</title>

  <!-- FONT & ICON -->
  <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;700&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

  <!-- ✅ reCAPTCHA script -->
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>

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

    /* ================= HERO ================= */
    .header-img {
      margin-top: 70px;
      position: relative;
      height: 350px;
      overflow: hidden;
    }

    .header-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .header-img::after {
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

    .header-img h1 {
      position: absolute;
      bottom: 40px;
      left: 120px;
      color: white;
      font-size: 32px;
      font-weight: 700;
      z-index: 2;
    }

    /* ================= FORM ================= */
    .form-section {
      padding: 60px 120px;
    }

    .form-section h2 {
      font-size: 20px;
      font-weight: 700;
      color: #222;
      margin-bottom: 30px;
    }

    .contact-form {
      display: flex;
      flex-direction: column;
      gap: 25px;
    }

    .form-row {
      display: flex;
      gap: 40px;
      flex-wrap: wrap;
    }

    .form-group {
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .form-group label {
      font-weight: 500;
      margin-bottom: 8px;
      color: #333;
    }

    .form-group input,
    .form-group textarea {
      border: none;
      border-bottom: 1px solid #ccc;
      padding: 8px;
      font-size: 14px;
      outline: none;
      transition: border-color 0.3s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
      border-color: #2f73c0;
    }

    .form-group textarea {
      min-height: 100px;
      resize: vertical;
    }

    .form-bottom {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 20px;
    }

    .g-recaptcha {
      transform: scale(0.95);
      transform-origin: left;
    }

    .btn-send {
      border: 2px solid #114b89;
      background: transparent;
      color: #114b89;
      font-weight: 700;
      padding: 10px 25px;
      border-radius: 25px;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-send:hover {
      background: #114b89;
      color: white;
    }

    /* ================= LOKASI ================= */
    .location {
      padding: 60px 120px;
    }

    .location h2 {
      margin-bottom: 30px;
      font-size: 20px;
      color: #222;
      font-weight: 700;
    }

    .location-box {
      display: flex;
      flex-direction: column;
      gap: 40px;
    }

    .location-box h3 {
      color: #000;
      font-weight: 600;
      margin-bottom: 8px;
    }

    .location-box p {
      color: #000;
      font-weight: 400;
      margin: 4px 0;
    }

    /* ================= FOOTER ================= */
    .footer-top {
      background: #f3f5fa;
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
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 1024px) {
      .navbar {
        padding: 0 30px;
      }
      .form-section, .location {
        padding: 50px 60px;
      }
      .header-img h1 {
        left: 60px;
        font-size: 28px;
      }
    }

    @media (max-width: 768px) {
      .navbar {
        flex-wrap: wrap;
        height: auto;
        padding: 10px 20px;
      }
      .nav-center {
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        margin-top: 10px;
      }
      .nav-right {
        margin-top: 10px;
      }
      .form-section, .location {
        padding: 40px 20px;
      }
      .form-row {
        flex-direction: column;
      }
      .header-img {
        height: 250px;
      }
      .header-img h1 {
        left: 30px;
        font-size: 24px;
      }
      .btn-primary {
        padding: 6px 14px;
        font-size: 13px;
      }
    }

    @media (max-width: 480px) {
      .header-img {
        height: 200px;
      }
      .header-img h1 {
        left: 20px;
        bottom: 20px;
        font-size: 20px;
      }
      .navbar {
        padding: 10px;
        flex-direction: column;
        gap: 10px;
      }
      .logo img {
        width: 35px;
        height: 35px;
      }
      .logo span {
        font-size: 18px;
      }
      .search-box input {
        width: 100px;
      }
      .form-section, .location {
        padding: 30px 15px;
      }
      .form-group input, .form-group textarea {
        font-size: 13px;
      }
      .btn-send {
        width: 100%;
        text-align: center;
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

    <div class="nav-center">
      <a href="{{ url('/') }}">Home</a>
      <a href="{{ url('/tentang') }}">Tentang Kami</a>
      <a href="{{ url('/layanan') }}">Layanan Kami</a>
      <a href="{{ url('/artikel') }}">Artikel</a>
      <a href="{{ url('/hubungi') }}" class="active">Hubungi Kami</a>
    </div>

    <div class="nav-right">
      <div class="search-box">
        <input type="text" placeholder="Ketik Pencarian...">
      </div>
      <a href="#" class="btn-primary">DAFTAR ON-LINE</a>
    </div>
  </div>

  <!-- HERO IMAGE -->
  <section class="header-img">
    <img src="{{ asset('images/images/becak.png') }}" alt="Gedung Inaklug"> 
    <h1>HUBUNGI KAMI</h1>
  </section>

  <!-- FORM KIRIM PESAN -->
  <section class="form-section">
    <h2>KIRIM PESAN</h2>
    <form class="contact-form" action="#" method="POST">
      <div class="form-row">
        <div class="form-group">
          <label for="nama">Nama*</label>
          <input type="text" id="nama" name="nama" placeholder="Nama lengkap Anda" required>
        </div>
        <div class="form-group">
          <label for="email">Email*</label>
          <input type="email" id="email" name="email" placeholder="Alamat E-mail Anda" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="perusahaan">Perusahaan/Organisasi</label>
          <input type="text" id="perusahaan" name="perusahaan" placeholder="Nama Perusahaan / Organisasi">
        </div>
        <div class="form-group">
          <label for="telepon">Telepon</label>
          <input type="text" id="telepon" name="telepon" placeholder="Nomor telepon Anda">
        </div>
      </div>

      <div class="form-group">
        <label for="pesan">Isi Pesan*</label>
        <textarea id="pesan" name="pesan" placeholder="Isi pesan Anda ..." required></textarea>
      </div>

      <div class="form-bottom">
        <!-- ✅ reCAPTCHA -->
        <div class="g-recaptcha" data-sitekey="6LcjcAMsAAAAAHFfaYiDVVfQCDAo3rAa5gT3u4Mi"></div>
        <button type="submit" class="btn-send">KIRIM PESAN</button>
      </div>
    </form>
  </section>

  <!-- LOKASI -->
  <section class="location">
    <h2>LOKASI KAMI</h2>
    <div class="location-box">
      <div>
        <h3>Kantor Pusat</h3>
        <p>Gedung Ir. H. M. Suseno - Jl. R.P. Soeroso No.6, Menteng, Jakarta Pusat</p>
        <p>Phone: (6285) 286754052 - Fax: (6285) 286754052</p>
        <p>Hotline: +6285286754052 / +6285286754052</p>
      </div>
      <div>
        <h3>Kantor Cabang</h3>
        <p>Gedung Ir. H. M. Suseno - Jl. R.P. Soeroso No.6, Menteng, Jakarta Pusat</p>
        <p>Phone: (6285) 286754052 - Fax: (6285) 286754052</p>
        <p>Hotline: +6285286754052 / +6285286754052</p>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer-bottom">
    <p>Copyright © 2020 - Inaklug Indonesia | Hak cipta dilindungi undang-undang.</p>
  </footer>

</body>
</html>