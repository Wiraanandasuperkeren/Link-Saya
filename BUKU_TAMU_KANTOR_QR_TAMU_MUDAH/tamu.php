<?php
require "config/database.php";
$pegawai=$pdo->query("SELECT * FROM pegawai WHERE status='Aktif' ORDER BY nama_pegawai")->fetchAll();
$error=""; $success=false; $token=null; $nama="";

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $nama=trim($_POST["nama_tamu"]??"");
    $hp=trim($_POST["no_hp"]??"");
    $instansi=trim($_POST["instansi"]??"");
    $alamat=trim($_POST["alamat"]??"");
    $pid=(int)($_POST["pegawai_id"]??0);
    $keperluan=trim($_POST["keperluan"]??"");

    if($nama!=="" && $pid>0 && $keperluan!==""){
        try{
            $pdo->beginTransaction();
            $s=$pdo->prepare("INSERT INTO tamu(nama_tamu,no_hp,instansi,alamat) VALUES(?,?,?,?)");
            $s->execute([$nama,$hp,$instansi,$alamat]);
            $tid=(int)$pdo->lastInsertId();
            $token=bin2hex(random_bytes(24));
            $s=$pdo->prepare("INSERT INTO kunjungan(tamu_id,pegawai_id,tanggal,jam_masuk,keperluan,status,qr_token) VALUES(?,?,CURDATE(),CURTIME(),?,'Menunggu',?)");
            $s->execute([$tid,$pid,$keperluan,$token]);
            $pdo->commit(); $success=true;
        }catch(Throwable $e){
            if($pdo->inTransaction()) $pdo->rollBack();
            $error="Pendaftaran gagal. Silakan coba lagi.";
        }
    }else $error="Nama, pegawai tujuan, dan keperluan wajib diisi.";
}
$base=(isset($_SERVER["HTTPS"])&&$_SERVER["HTTPS"]!=="off"?"https":"http")."://".$_SERVER["HTTP_HOST"].rtrim(dirname($_SERVER["SCRIPT_NAME"]),"/");
$qr=$success ? $base."/proses_scan.php?token=".urlencode($token) : "";
?>
<!doctype html><html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Kunjungan Tamu Kantor</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(135deg,#eff6ff,#f8fafc);min-height:100vh}.hero{background:#172554;color:#fff;border-radius:0 0 28px 28px}
.card{border:0;border-radius:20px}.step{width:42px;height:42px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;background:#dbeafe;color:#1d4ed8;font-weight:700}
.qrbox{background:#fff;border:2px dashed #cbd5e1;border-radius:20px;padding:20px}
</style></head><body>
<div class="hero py-4 mb-4"><div class="container"><div class="d-flex align-items-center gap-3">
<div class="fs-1">🏢</div><div><h3 class="mb-1">Buku Tamu Kantor</h3><div class="opacity-75">Registrasi kunjungan cepat & mudah</div></div>
</div></div></div>
<div class="container pb-5">
<?php if($error):?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif;?>
<?php if($success):?>
<div class="card shadow-sm mx-auto" style="max-width:620px"><div class="card-body p-4 text-center">
<div class="text-success fs-1">✓</div><h3>Pendaftaran Berhasil!</h3><p class="text-muted">Tunjukkan QR Code ini kepada petugas saat datang.</p>
<div class="qrbox my-3"><div id="qrcode" class="d-inline-block"></div></div>
<h5><?=htmlspecialchars($nama)?></h5><p class="small text-muted">Simpan halaman ini atau cetak QR Code.</p>
<button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak QR</button>
<a href="tamu.php" class="btn btn-outline-secondary">Daftar Lagi</a></div></div>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>new QRCode(document.getElementById("qrcode"),{text:<?=json_encode($qr)?>,width:280,height:280});</script>
<?php else:?>
<div class="row g-4 justify-content-center"><div class="col-lg-8"><div class="card shadow-sm"><div class="card-body p-4 p-md-5">
<div class="d-flex gap-3 mb-4"><span class="step">1</span><div><h4 class="mb-1">Isi Data Kunjungan</h4><div class="text-muted">Hanya perlu beberapa data.</div></div></div>
<form method="post" class="row g-3">
<div class="col-md-6"><label class="form-label fw-semibold">Nama Lengkap *</label><input name="nama_tamu" class="form-control form-control-lg" required></div>
<div class="col-md-6"><label class="form-label fw-semibold">No. HP</label><input name="no_hp" class="form-control form-control-lg" inputmode="tel"></div>
<div class="col-md-6"><label class="form-label fw-semibold">Instansi</label><input name="instansi" class="form-control form-control-lg"></div>
<div class="col-md-6"><label class="form-label fw-semibold">Alamat</label><input name="alamat" class="form-control form-control-lg"></div>
<div class="col-12"><label class="form-label fw-semibold">Pegawai yang Ingin Ditemui *</label>
<select name="pegawai_id" class="form-select form-select-lg" required><option value="">Pilih pegawai</option>
<?php foreach($pegawai as $p):?><option value="<?=$p["id"]?>"><?=htmlspecialchars($p["nama_pegawai"])?> — <?=htmlspecialchars($p["bagian"])?></option><?php endforeach;?>
</select></div>
<div class="col-12"><label class="form-label fw-semibold">Keperluan Kunjungan *</label><textarea name="keperluan" class="form-control" rows="3" placeholder="Contoh: Konsultasi, mengantar dokumen, rapat..." required></textarea></div>
<div class="col-12"><button class="btn btn-primary btn-lg w-100"><i class="bi bi-qr-code me-2"></i>Daftar & Buat QR Kunjungan</button></div>
</form></div></div></div>
<div class="col-lg-4"><div class="card shadow-sm"><div class="card-body p-4"><h5>Caranya mudah</h5>
<div class="d-flex gap-3 my-3"><span class="step">1</span><div><b>Isi formulir</b><br><small class="text-muted">Masukkan data kunjungan.</small></div></div>
<div class="d-flex gap-3 my-3"><span class="step">2</span><div><b>Dapatkan QR</b><br><small class="text-muted">QR muncul otomatis.</small></div></div>
<div class="d-flex gap-3 my-3"><span class="step">3</span><div><b>Tunjukkan ke petugas</b><br><small class="text-muted">Petugas melakukan scan.</small></div></div>
</div></div></div></div>
<?php endif;?></div></body></html>
