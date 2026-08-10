<?php
session_start(); require "config/database.php";
if(isset($_SESSION["admin_id"])){header("Location: dashboard.php");exit;}
$error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $u=trim($_POST["username"]??""); $p=$_POST["password"]??"";
 $s=$pdo->prepare("SELECT * FROM users WHERE username=? LIMIT 1"); $s->execute([$u]); $x=$s->fetch();
 if($x && password_verify($p,$x["password"])){
   $_SESSION["admin_id"]=$x["id"]; $_SESSION["admin_nama"]=$x["nama"];
   header("Location: dashboard.php"); exit;
 }
 $error="Username atau password salah.";
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login Buku Tamu</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container"><div class="row justify-content-center align-items-center" style="min-height:100vh"><div class="col-md-4">
<div class="card shadow"><div class="card-body p-4"><h3 class="text-center">Buku Tamu Kantor</h3><p class="text-center text-muted">Login Admin</p>
<?php if($error):?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif;?>
<form method="post"><input class="form-control mb-3" name="username" placeholder="Username" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
<button class="btn btn-primary w-100">Masuk</button></form><hr><small>admin / admin123</small>
</div></div></div></div></div></body></html>
