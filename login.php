<?php
// Halaman login admin RajutKu.
// Memulai sesi pengguna agar status login bisa disimpan.
session_start();

// Cek apakah form login sudah dikirim.
if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "Ryl" && $password == "gg"){

        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;

        header("Location: index.php");
        exit();

    }else{

        $error = "Username atau Password Salah!";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login RajutKu</title>

<style>

/* ================= CSS ================= */

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#ff9ecf,#c084fc);
}

.login-box{
background:white;
width:400px;
padding:35px;
border-radius:20px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,.2);
}

.login-box h1{
color:#ff69b4;
margin-bottom:10px;
}

.login-box p{
margin-bottom:20px;
}

.login-box input{
width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ddd;
border-radius:10px;
}

.login-box button{
width:100%;
padding:12px;
border:none;
border-radius:10px;
background:#ff69b4;
color:white;
font-size:16px;
cursor:pointer;
}

.login-box button:hover{
background:#ff4da6;
}

.error{
color:red;
margin-bottom:10px;
}

.show-password{
cursor:pointer;
color:#ff69b4;
margin-top:10px;
}

/* ================= CSS ================= */

</style>

</head>
<body>

<!-- ================= HTML ================= -->


<div class="login-box">

<h1>🧶 RajutKu</h1>

<p>Login Admin</p>

<?php
if(isset($error)){
echo "<div class='error'>$error</div>";
}
?>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
id="password"
placeholder="Password"
required>

<div
class="show-password"
onclick="lihatPassword()">
👁 Lihat Password
</div>

<br><br>

<button
type="submit"
name="login">
Masuk
</button>

</form>

</div>

<!-- ================= HTML ================= -->

<script>

/* ================= JAVASCRIPT ================= */

function lihatPassword(){

let pass =
document.getElementById("password");

if(pass.type === "password"){
pass.type = "text";
}else{
pass.type = "password";
}

}

/* ================= JAVASCRIPT ================= */

</script>

</body>
</html>