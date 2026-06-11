<?php
// Memulai sesi pengguna untuk menyimpan status login.
session_start();

// Variabel untuk menampung pesan notifikasi.
$message = "";

// Cek apakah tombol daftar sudah ditekan.

if (isset($_POST['register'])) {

    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($nama !== '' && $email !== '' && $password !== '') {

        $_SESSION['login'] = true;
        $_SESSION['username'] = $nama;

        header("Location: index.php");
        exit();

    } else {

        $message = "Silakan isi seluruh data terlebih dahulu.";

    }
}
?><!DOCTYPE html><html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register RajutKu</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><style>
body{
    background:linear-gradient(135deg,#fff5f8,#efe2ff);
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

main{
    flex:1;
}

.register-card{
    max-width:500px;
    margin:50px auto;
    border:none;
    border-radius:20px;
}

.judul{
    color:#8a2be2;
    font-weight:bold;
}

.btn-ungu{
    background:#8a2be2;
    color:white;
}

.btn-ungu:hover{
    background:#741bc1;
    color:white;
}
</style></head>
<body><?php include 'includes/header.php'; ?><main class="container"><div class="card register-card shadow"><div class="card-body p-4"><h2 class="text-center judul mb-3">
🧶 Daftar Akun RajutKu
</h2><p class="text-center text-muted">
Buat akun untuk menikmati pengalaman belanja yang lebih mudah.
</p><?php if($message!=""): ?><div class="alert alert-success">
<?php echo $message; ?>
</div><?php endif; ?><form method="POST"><div class="mb-3">
<label class="form-label">Nama Lengkap</label>
<input type="text"
       name="nama"
       class="form-control"
       placeholder="Contoh: Beryl Ganteng"
       required>
</div><div class="mb-3">
<label class="form-label">Email</label>
<input type="email"
       name="email"
       class="form-control"
       placeholder="contoh@gmail.com"
       required>
</div><div class="mb-3">
<label class="form-label">Password</label>
<input type="password"
       name="password"
       class="form-control"
       placeholder="Masukkan password"
       required>
</div><button type="submit"
name="register"
class="btn btn-ungu w-100">

Daftar

</button></form><p class="text-center mt-3">
Sudah punya akun?
<a href="login.php">Login di sini</a>
</p></div></div></main><?php include 'includes/footer.php'; ?><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body>
</html>