<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>RajutKu</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f3ecff;
min-height:100vh;
display:flex;
flex-direction:column;
}



#menu a.active{
color:#8a2be2;
font-weight:700;
text-shadow:0 0 6px rgba(255,255,255,0.35);
}


.active{
opacity:1;
}

.hero{
text-align:center;
padding:50px 20px;
}

.hero h1{
font-size:clamp(2rem, 6vw, 2.8rem);
color:#8a2be2;
margin-bottom:15px;
line-height:1.2;
}

.hero p{
font-size:clamp(1rem, 2.5vw, 1.125rem);
margin-bottom:20px;
max-width:700px;
margin-left:auto;
margin-right:auto;
}

.btn{
background:#8a2be2;
color:white;
padding:12px 20px;
text-decoration:none;
border-radius:10px;
display:inline-block;
transition:transform 0.2s ease, background 0.2s ease;
}

.btn:hover{
background:#6f1bb8;
transform:translateY(-1px);
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));
gap:20px;
padding:20px;
max-width:1200px;
margin:0 auto;
}

.carousel-wrap{
  display:flex;
  align-items:center;
  gap:10px;
  margin:20px;
}

.product-carousel{
  display:flex;
  overflow-x:auto;
  scroll-behavior:smooth;
  gap:16px;
  padding:6px 2px 10px;
  flex:1;
}

.product-carousel::-webkit-scrollbar{
  height:8px;
}

.product-carousel{
display:flex;
overflow-x:auto;
scroll-behavior:smooth;
gap:16px;
}

.carousel-btn{
  background:#8a2be2;
  color:white;
  border:none;
  border-radius:50%;
  width:40px;
  height:40px;
  font-size:24px;
  cursor:pointer;
}

.card{
background:white;
width:100%;
max-width:320px;
justify-self:center;
padding:15px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
text-align:center;
}

.card img{
width:100%;
height:220px;
object-fit:cover;
border-radius:10px;
}

.card h3{
margin-top:10px;
color:#ff69b4;
}

.card p{
color:#555;
font-weight:bold;
}

.dots{
  display:flex;
  justify-content:center;
  gap:8px;
  margin-top:8px;
}

.dot{
  width:10px;
  height:10px;
  border-radius:50%;
  background:#ffc0db;
  cursor:pointer;
  transition:all 0.3s;
}

.dot.active-dot{
  background:#ff69b4;
  transform:scale(1.15);
}
main{flex:1;}

footer{
background:#8a2be2;
color:white;
text-align:center;
padding:20px;
margin-top:auto;
font-size:0.95rem;
}

.site-footer {
  background: #8a2be2;
  color: #fff;
  padding: 28px 18px;
  margin-top: auto;
}

.site-footer .footer-inner {
  max-width: 1100px;
  margin: 0 auto;
  text-align: center;
}

.site-footer h3 {
  margin-bottom: 10px;
  font-size: 1.4rem;
}

.site-footer p {
  margin: 6px 0;
}

.site-footer .social-links {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 10px;
  margin: 12px 0;
}

.site-footer .social-links a {
  color: #fff;
  text-decoration: none;
  font-weight: 600;
}

.site-footer .social-links a:hover {
  text-decoration: underline;
}

.site-footer .copyright {
  font-size: 0.95rem;
  opacity: 0.95;
}

@media (max-width: 768px) {
  .hero {
    padding: 35px 15px 20px;
  }

  .cards {
    grid-template-columns: 1fr;
    gap: 15px;
    padding: 15px;
  }

  .card {
    max-width: none;
  }

  .card img {
    height: 180px;
  }

  .btn {
    width: 100%;
    text-align: center;
  }
}
</style>
</head>
<body>
  <?php include 'includes/header.php'; ?>
<section class="hero"><h1>🧶 Selamat Datang di RajutKu</h1><p>
Boneka rajut handmade lucu, unik, dan dibuat dengan penuh ketelitian.
</p>
</section><h2 style="text-align:center;color:#8a2be2;margin-top:20px;">
Produk Unggulan
</h2><div class="cards"><div class="card">
<img src="img/ubur-ubur.jpeg" alt="Ubur-Ubur">
<h3>🪼 Ubur-Ubur Rajut</h3>
<p>
Boneka rajut yang lembut dan menggemaskan, cocok untuk hadiah maupun dekorasi kamar.
</p>
<br>
<a href="produk.php" class="btn">Lihat Produk</a>
</div><div class="card">
<img src="img/penyu.jpeg" alt="Penyu">
<h3>🐢 Penyu Rajut</h3>
<p>
Dibuat secara handmade dengan desain unik dan warna yang menarik.
</p>
<br>
<a href="produk.php" class="btn">Lihat Produk</a>
</div><div class="card">
<img src="img/lebah.jpeg" alt="Lebah">
<h3>🐝 Lebah Rajut</h3>
<p>
Boneka mungil yang lucu dan cocok dijadikan koleksi ataupun hadiah.
</p>
<br>
<a href="produk.php" class="btn">Lihat Produk</a>
</div></div><section style="padding:40px 20px;text-align:center;"><h2 style="color:#8a2be2;margin-bottom:20px;">
Testimoni Pelanggan
</h2><div class="cards"><div class="card">
<p>"Bonekanya lucu banget dan jahitannya rapi!"</p>
<strong>- Nabila</strong>
</div><div class="card">
<p>"Produknya sesuai foto dan kualitasnya bagus."</p>
<strong>- Salsa</strong>
</div><div class="card">  
<p>"Cocok banget buat hadiah ulang tahun."</p>
<strong>- Rani</strong>
</div></div>

<section style="padding:20px 20px 40px; text-align:center; max-width:900px; margin:0 auto;">
  <h3 style="color:#8a2be2; margin-bottom:10px;">⭐ Penilaian Pelanggan</h3>
  <p style="color:#555; margin-bottom:12px;">Kami selalu berusaha memberikan kualitas terbaik. Lihat ulasan lengkap dan rating pelanggan di halaman testimoni kami.</p>
  <a href="testimoni_rating.php" class="btn">Lihat Semua Testimoni & Rating</a>
</section>

<footer class="site-footer">
  <div class="footer-inner">
    <h3>RajutKu</h3>
    <p>Handmade Crochet Store</p>
    <div class="social-links">
      <a href="https://wa.me/628979003750" target="_blank">WhatsApp</a>
      <a href="https://instagram.com/agnes_ameliaaaa" target="_blank">Instagram</a>
      <a href="https://www.facebook.com/" target="_blank">Facebook</a>
      <a href="https://www.tiktok.com/" target="_blank">TikTok</a>
    </div>
    <p class="copyright">&copy; 2026 RajutKu | Handmade Crochet Store</p>
  </div>
</footer>

<script>

function scrollProducts(direction){
const carousel=document.getElementById("productCarousel");
const card=carousel.querySelector(".card");
const move=card.offsetWidth+16;
carousel.scrollBy({
left:direction*move,
behavior:"smooth"
});
}

function autoScrollProducts(){
const carousel=document.getElementById("productCarousel");
const card=carousel.querySelector(".card");
const move=card.offsetWidth+16;
const maxScroll=carousel.scrollWidth-carousel.clientWidth;
if(carousel.scrollLeft>=maxScroll){carousel.scrollTo({
left:0,
behavior:"smooth"
});
}else{
carousel.scrollBy({
left:move,
behavior:"smooth"
});
}
}

function updateDots() {
  const carousel = document.getElementById('productCarousel');
  const cards = carousel.children;
  const index = Math.round(carousel.scrollLeft / 280);
  const dots = document.querySelectorAll('.dot');
  dots.forEach((dot, i) => dot.classList.toggle('active-dot', i === index));
}

function createDots() {
  const carousel = document.getElementById('productCarousel');
  const dots = document.getElementById('carouselDots');
  const count = Math.ceil(carousel.children.length / 1);
  dots.innerHTML = '';
  for (let i = 0; i < count; i++) {
    const dot = document.createElement('span');
    dot.className = 'dot';
    dot.addEventListener('click', () => {
      carousel.scrollTo({ left: i * 280, behavior: 'smooth' });
      updateDots();
    });
    dots.appendChild(dot);
  }
  updateDots();
}


createDots();
setInterval(autoScrollProducts, 3000);

</script>

</body>
</html>