<?php
session_start();

$diskon = (isset($_SESSION['login']) && $_SESSION['login']) ? 20 : 0;

$produk = [
  ["hantu.jpeg", "Hantu", 15000],
  ["lebah.jpeg", "Lebah", 20000],
  ["octopus.jpeg", "Octopus", 25000],
  ["paus.jpeg", "Paus", 22000],
  ["penyu.jpeg", "Penyu", 27000],
  ["ubur-ubur.jpeg", "Ubur-Ubur", 22000]
];
?><!DOCTYPE html><html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Produk RajutKu</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><style>
body{
    background: linear-gradient(135deg,#fff5f8,#efe2ff);
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

main{
    flex:1;
}

.judul{
    text-align:center;
    color:#8a2be2;
    margin:30px 0;
    font-weight:bold;
}

.card{
    border:none;
    border-radius:18px;
    transition:0.3s;
    cursor:pointer;
}

.card:hover{
    transform:translateY(-5px);
}

.card img{
    height:220px;
    object-fit:cover;
    border-radius:18px 18px 0 0;
}

footer{
    background:#8a2be2;
    color:white;
    text-align:center;
    padding:15px;
    margin-top:auto;
}

.site-footer .social-links a {
  color: #fff;
  text-decoration: none;
  font-weight: 600;
}

.modal img{
    max-height:300px;
    object-fit:cover;
}
</style></head>
<body><?php include 'includes/header.php'; ?><main class="container"><h1 class="judul">Produk RajutKu</h1><div class="row"><?php foreach($produk as $index => $p): $hargaBaru = $p[2] * (100 - $diskon) / 100; ?><div class="col-md-4 mb-4"><div class="card shadow h-100"
     data-bs-toggle="modal"
     data-bs-target="#produk<?= $index ?>"><img src="img/<?php echo $p[0]; ?>"
class="card-img-top"
alt="<?php echo $p[1]; ?>">

<div class="card-body text-center"><h5 class="card-title">
<?php echo $p[1]; ?>
</h5><?php if($diskon > 0): ?><p class="text-success fw-bold mb-1">🎉 Diskon 20% untuk member</p><?php endif; ?><p class="fw-bold text-primary mb-1">
Rp<?php echo number_format($hargaBaru,0,',','.'); ?>
</p><?php if($diskon > 0): ?><p class="text-muted text-decoration-line-through mb-1">
Harga lama: Rp<?php echo number_format($p[2],0,',','.'); ?>
</p><?php endif; ?><p class="card-text">
Klik untuk melihat detail produk.
</p></div>
</div>
</div><?php endforeach; ?></div></main><footer class="site-footer">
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
</footer><?php foreach($produk as $index => $p): $hargaBaru = $p[2] * (100 - $diskon) / 100; ?><div class="modal fade" id="produk<?= $index ?>" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header">
<h5 class="modal-title"><?php echo $p[1]; ?></h5><button type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div><div class="modal-body text-center"><img src="img/<?php echo $p[0]; ?>"
class="img-fluid rounded mb-3">

<?php if($diskon > 0): ?><p class="text-success fw-bold mb-2">🎉 Diskon 20% untuk member aktif</p><?php endif; ?><h4 class="text-primary">
Rp<?php echo number_format($hargaBaru,0,',','.'); ?>
</h4><?php if($diskon > 0): ?><p class="text-muted text-decoration-line-through mb-2">
Harga lama: Rp<?php echo number_format($p[2],0,',','.'); ?>
</p><?php endif; ?><p>
Boneka rajut handmade premium yang dibuat dengan benang berkualitas.
Lembut, unik, dan cocok dijadikan hadiah maupun koleksi pribadi.
</p><p>
✔ Handmade<br>
✔ Bahan lembut<br>
✔ Cocok untuk hadiah<br>
✔ Produk lokal Sidoarjo
</p><?php if($diskon == 0): ?><p class="text-warning fw-semibold small mt-2">Register terlebih dahulu untuk mengakses pembelian dan mendapatkan diskon 20%.</p><?php endif; ?><?php $beliLink = $diskon > 0 ? 'https://wa.me/628979003750?text=' . urlencode('Halo RajutKu, saya ingin memesan produk '.$p[1].' dengan harga Rp'.number_format($hargaBaru,0,',','.')) : 'contact.php'; ?><a href="<?php echo $beliLink; ?>"
<?php if($diskon > 0): ?>target="_blank"<?php endif; ?>
class="btn btn-success w-100">

🛒 Beli Sekarang

</a></div></div>
</div>
</div><?php endforeach; ?><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body>
</html>