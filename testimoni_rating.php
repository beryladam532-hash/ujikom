<?php
// Memulai sesi pengguna untuk mengenali status login.
session_start();
?>

<!-- Halaman testimoni dan rating pelanggan -->
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Testimoni & Rating - RajutKu</title>
<style>
  * {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
  }

  body {
    margin: 0;
    background: linear-gradient(135deg, #fff5f8, #efe2ff);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  main {
    flex: 1;
    padding: 30px 16px 50px;
  }

  .container {
    max-width: 1100px;
    margin: 0 auto;
  }

  .hero {
    text-align: center;
    margin-bottom: 24px;
  }

  .hero h1 {
    color: #8a2be2;
    font-size: clamp(1.8rem, 5vw, 2.6rem);
    margin-bottom: 10px;
  }

  .hero p {
    color: #555;
    max-width: 800px;
    margin: 0 auto;
    line-height: 1.5;
  }

  .summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
    margin: 24px 0 30px;
  }

  .box {
    background: white;
    border-radius: 18px;
    padding: 18px;
    box-shadow: 0 8px 18px rgba(0, 0, 0, .08);
    text-align: center;
  }

  .box h3 {
    margin: 6px 0;
    color: #8a2be2;
    font-size: 1.2rem;
  }

  .big {
    font-size: 2rem;
    font-weight: 700;
    color: #ff69b4;
  }

  .stars {
    color: #ffb703;
    font-size: 1.1rem;
    letter-spacing: 2px;
  }

  .grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 18px;
  }

  .card {
    background: white;
    border-radius: 18px;
    padding: 18px;
    box-shadow: 0 8px 18px rgba(0, 0, 0, .08);
  }

  .card .name {
    font-weight: 700;
    color: #8a2be2;
    margin-bottom: 6px;
  }

  .card .rating {
    color: #ffb703;
    margin-bottom: 8px;
  }

  .card p {
    color: #555;
    line-height: 1.5;
    margin: 0;
  }

  .badge {
    display: inline-block;
    margin-top: 8px;
    padding: 6px 10px;
    border-radius: 999px;
    background: #f3e8ff;
    color: #8a2be2;
    font-size: .9rem;
    font-weight: 700;
  }

  .cta {
    text-align: center;
    margin-top: 24px;
  }

  .btn {
    display: inline-block;
    background: #8a2be2;
    color: #fff;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 10px;
    font-weight: 700;
  }

  .btn:hover {
    background: #6f1bb8;
  }
</style>
</head>
<body>
  <?php include 'includes/header.php'; ?>

  <main>
    <div class="container">
      <section class="hero">
        <h1>⭐ Testimoni & Rating Pelanggan</h1>
        <p>Inilah review pelanggan RajutKu. Setiap produk handmade kami dibuat dengan hati-hati, lembut, dan penuh detail agar pelanggan merasa puas saat membeli.</p>
      </section>

      <section class="summary">

        <article class="box">
          <div class="big">4.9/5</div>
          <h3>Rating Rata-rata</h3>
          <div class="stars">★★★★★</div>
        </article>

        <article class="box">
          <div class="big">120+</div>
          <h3>Ulasan Pelanggan</h3>
          <p style="color:#555;">Jumlah review yang sudah kami terima dari pembeli setia.</p>
        </article>
        <article class="box">
          <div class="big">98%</div>
          <h3>Puasan Pembeli</h3>
          <p style="color:#555;">Banyak pelanggan yang merasa produk kami bagus dan cocok untuk hadiah.</p>
        </article>
      </section>

      <section class="grid">

        <article class="card">
          <div class="name">M*****</div>
          <div class="rating">★★★★★</div>
          <p>"Bonekanya lucu banget, jahitannya rapi, dan lembut sekali. Cocok untuk hadiah ulang tahun!"</p>
          <span class="badge">Produk Ubur-Ubur</span>
        </article>

        <article class="card">
          <div class="name">S****</div>
          <div class="rating">★★★★★</div>
          <p>"Saya suka kualitas benangnya, warnanya cerah, dan detailnya bagus. Pengiriman juga cepat."</p>
          <span class="badge">Produk Paus</span>
        </article>

        <article class="card">
          <div class="name">R****</div>
          <div class="rating">★★★★★</div>
          <p>"Cocok banget untuk dekorasi kamar dan hadiah. Saya sudah pesan dua kali karena hasilnya memuaskan."</p>
          <span class="badge">Produk Lebah</span>
        </article>

        <article class="card">
          <div class="name">A****</div>
          <div class="rating">★★★★☆</div>
          <p>"Produk bagus, tapi saya berharap ada lebih banyak pilihan warna. Secara keseluruhan, saya puas dengan pembelian ini."</p>
          <span class="badge">Produk Ubur-Ubur</span>
        </article>

        <article class="card">
          <div class="name">I*****</div>
          <div class="rating">★★★★★</div>
          <p>"Boneka rajut yang sangat lucu dan berkualitas. Saya sudah merekomendasikan ke teman-teman saya!"</p>
          <span class="badge">Produk Octopus</span>
        </article>

        <article class="card">
          <div class="name">B*****</div>
          <div class="rating">★★★★★</div>
          <p>"Sangat puas dengan produk ini. Cocok untuk hadiah ulang tahun anak saya, dan dia sangat menyukainya!"</p>
          <span class="badge">Produk Lebah</span>
        </article>
      </section>

      <section class="cta">
        <a href="produk.php" class="btn">Lihat Produk Kami</a>
      </section>
    </div>
  </main>

  <?php include 'includes/footer.php'; ?>
</body>
</html>
