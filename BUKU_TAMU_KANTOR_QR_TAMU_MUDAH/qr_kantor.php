<?php
$base=(isset($_SERVER["HTTPS"])&&$_SERVER["HTTPS"]!=="off"?"https":"http")."://".$_SERVER["HTTP_HOST"].rtrim(dirname($_SERVER["SCRIPT_NAME"]),"/");
$url=$base."/tamu.php";
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>QR Kunjungan Kantor</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f8fafc}.poster{max-width:620px;margin:40px auto;background:#fff;border-radius:28px;padding:45px;text-align:center;box-shadow:0 10px 40px #0001}</style></head>
<body><div class="poster"><div style="font-size:55px">🏢</div><h1>Scan untuk Berkunjung</h1><p class="lead text-muted">Gunakan kamera HP untuk membuka formulir tamu kantor.</p>
<div id="qrcode" class="d-inline-block my-3"></div><h5>Isi data → Dapatkan QR → Tunjukkan ke petugas</h5>
<button onclick="window.print()" class="btn btn-primary mt-3">Cetak Poster</button></div>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>new QRCode(document.getElementById("qrcode"),{text:<?=json_encode($url)?>,width:330,height:330});</script></body></html>
