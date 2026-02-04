<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SinyalKata - Jembatan Komunikasi untuk Semua</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9f9;
      color: #333;
      line-height: 1.6;
    }

    header {
      background-color: #CDB6E4;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      display: flex;
      align-items: center;
      font-weight: bold;
      font-size: 1.2rem;
    }

    .logo img {
      height: 24px;
      margin-right: 10px;
    }

    .nav-menu a {
      text-decoration: none;
      margin-left: 1.5rem;
      font-weight: 600;
      color: black;
    }

.hero {
  padding: 4rem 1rem 2rem;
  background: linear-gradient(135deg, #cdb6e4, #a78bca);
  color: white;
}

.hero h1 {
  font-size: 2.5rem;
  margin-bottom: 0.5rem;
}

.hero h2 {
  font-weight: 400;
  font-size: 1.2rem;
  opacity: 0.9;
}

img.illustration {
  max-width: 500px;
  width: 90%;
  margin: 2rem auto;
  display: block;
  border-radius: 20px;
}

.content {
  max-width: 800px;
  margin: 0 auto;
  padding: 0 1rem 3rem;
  line-height: 1.8;
  font-size: 1rem;
  text-align: left;
}

.section-title {
  font-size: 1.4rem;
  color: #3b49f5;
  margin-top: 2.5rem;
  margin-bottom: 1rem;
  font-weight: bold;
  position: relative;
}

.testimonials {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 2rem;
  margin-top: 2rem;
}

.testimonial {
  background: #f5f5f5;
  padding: 1.5rem;
  border-radius: 15px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
  text-align: left;
}

.testimonial strong {
  color: #3b2f73;
  display: block;
  margin-bottom: 0.5rem;
}

    .footer {
      text-align: center;
      padding: 1rem;
      font-size: 0.9rem;
      color: #777;
    }

    @media (max-width: 600px) {
      .container {
        margin: 2rem 1rem;
        padding: 1.5rem;
      }
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">
      <img src="logo.png" alt="Logo SinyalKata" />
      SinyalKata
    </div>
    <nav class="nav-menu">
      <a href="index.php">Home</a>
      <a href="menu.php">Menu</a>
    </nav>
  </header>

<div class="hero">
  <h1>Selamat Datang di SinyalKata</h1>
  <h2>Jembatan Komunikasi untuk Semua</h2>
</div>

<img src="gambar_ilustrasi.png" alt="Ilustrasi Komunikasi Isyarat" class="illustration">

<div class="content">
  <div class="section-title">Tentang Kami</div>
  <p>
    SinyalKata hadir sebagai solusi digital untuk menjembatani kesenjangan komunikasi melalui bahasa isyarat. Kami percaya bahwa komunikasi adalah hak semua orang, termasuk mereka yang mengalami gangguan pendengaran.
  </p>
  <p>
    Dengan platform ini, kami mendukung pembelajaran dan penggunaan bahasa isyarat secara luas — baik bagi mereka yang membutuhkannya, maupun masyarakat umum yang ingin belajar untuk lebih inklusif.
  </p>

  <div class="section-title">Apa Kata Mereka</div>

  <div class="testimonials">
    <div class="testimonial">
      <strong>Ayu, 19 tahun</strong>
      “SinyalKata sangat membantu aku berkomunikasi di kampus. Dosen dan teman-temanku sekarang bisa lebih paham bahasa isyarat.”
    </div>
    <div class="testimonial">
      <strong>Pak Roni, Guru SLB</strong>
      “Platform ini sangat bermanfaat bagi kami dalam mengajarkan isyarat ke siswa dan orang tua. Visualisasinya jelas dan mudah dipahami.”
    </div>
        <div class="testimonial">
      <strong>Bayu, Siswa SMP</strong>
      “Website ini sangat membantu kami dalam berkomunikasi dan memudahkan mereka yang ingin belajar bahasa isyarat.”
    </div>
  </div>
</div>

  <div class="footer">
    &copy; 2025 SinyalKata. All rights reserved.
  </div>
</body>
</html>