<?php
// Menentukan halaman aktif untuk memberi highlight pada menu.
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!-- Style untuk tampilan navbar -->
<style>

.navbar{
background:#8a2be2;
padding:15px 20px;
display:flex;
justify-content:space-between;
align-items:center;
position:sticky;
top:0;
z-index:1000;
}

.logo{
color:white;
font-size:24px;
font-weight:bold;
}

.hamburger{
font-size:28px;
color:white;
cursor:pointer;
display:block;
}

#menu{
display:none;
position:absolute;
top:65px;
right:15px;
background:white;
list-style:none;
padding:15px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,.2);
min-width:150px;
}

#menu li{
margin:10px 0;
}

#menu a{
text-decoration:none;
color:#333;
font-weight:bold;
}

#menu a.active{
color:#8a2be2;
}

.show{
display:block !important;
}

@media(min-width:768px){

.hamburger{
display:none;
}

#menu{
display:flex !important;
position:static;
background:transparent;
box-shadow:none;
padding:0;
gap:20px;
}

#menu li{
margin:0;
}

#menu a{
color:white;
}

#menu a.active{
color:#ffd700;
}

}

</style><nav class="navbar"><div class="logo">
🧶 RajutKu
</div><div class="hamburger" onclick="toggleMenu()">
☰
</div><ul id="menu"><li>
<a href="index.php" class="<?= $currentPage=='index.php'?'active':'' ?>">
Home
</a>
</li><li>
<a href="produk.php" class="<?= $currentPage=='produk.php'?'active':'' ?>">
Produk
</a>
</li><li>
<a href="testimoni_rating.php" class="<?= $currentPage=='testimoni_rating.php'?'active':'' ?>">
Testimoni
</a>
</li><?php if(isset($_SESSION['username'])): ?>
<li>
<a href="index.php" class="<?= $currentPage=='index.php'?'active':'' ?>">
👋 Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
</a>
</li>
<?php else: ?>
<li>
<a href="contact.php" class="<?= $currentPage=='contact.php'?'active':'' ?>">
Register
</a>
</li>
<?php endif; ?><?php if(isset($_SESSION['login'])): ?><li>
<a href="logout.php">
Logout
</a>
</li><?php else: ?><li>
<a href="login.php">
Login
</a>
</li><?php endif; ?></ul></nav><script>

function toggleMenu(){

document
.getElementById("menu")
.classList.toggle("show");

}

document.addEventListener("click",function(e){

const menu=document.getElementById("menu");

const burger=document.querySelector(".hamburger");

if(
menu &&
burger &&
!menu.contains(e.target) &&
!burger.contains(e.target)
){
menu.classList.remove("show");
}

});

</script>