<?php
// Memulai sesi untuk menghapus data login saat logout.
session_start();

// Cek apakah pengguna benar-benar ingin logout.
if (isset($_GET['confirm']) && $_GET['confirm'] == '1') {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logout - RajutKu</title>
  <style>
    * { box-sizing: border-box; font-family: Arial, sans-serif; }
    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #fff5f8, #ffeaf3);
      color: #333;
    }
    .box {
      width: 92%;
      max-width: 420px;
      background: #ffffff;
      border-radius: 18px;
      box-shadow: 0 10px 25px rgba(255, 105, 180, 0.25);
      padding: 28px;
      text-align: center;
    }
    .box h2 {
      color: #ff69b4;
      margin-top: 0;
      margin-bottom: 10px;
      font-size: 24px;
    }
    .box p {
      color: #555;
      margin-bottom: 22px;
      line-height: 1.5;
    }
    .btn-row {
      display: flex;
      gap: 10px;
      justify-content: center;
    }
    button {
      border: none;
      border-radius: 10px;
      padding: 10px 18px;
      cursor: pointer;
      font-weight: bold;
      transition: 0.2s;
    }
    #btn-yes {
      background: #ff69b4;
      color: #fff;
    }
    #btn-no {
      background: #f2f2f2;
      color: #333;
      border: 1px solid #ddd;
    }
    button:hover { transform: translateY(-1px); }
  </style>
</head>
<body>
  <div class="box">
    <h2>Yakin ingin logout?</h2>
    <p>Kalau klik <strong>Iya</strong>, kamu akan keluar dari halaman admin. Kalau klik <strong>Tidak</strong>, kamu tetap bisa lanjut di web.</p>
    <div class="btn-row">
      <button id="btn-yes" type="button">Iya</button>
      <button id="btn-no" type="button">Tidak</button>
    </div>
  </div>

  <script>
    document.getElementById('btn-yes').addEventListener('click', function () {
      window.location.href = 'logout.php?confirm=1';
    });

    document.getElementById('btn-no').addEventListener('click', function () {
      window.location.href = 'index.php';
    });
  </script>
</body>
</html>