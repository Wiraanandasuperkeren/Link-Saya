<?php
require "config/database.php";
$pegawai=$pdo->query("SELECT * FROM pegawai WHERE status='Aktif' ORDER BY nama_pegawai")->fetchAll();
$token=null;$success=false;$error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $nama=trim($_POST["nama_tamu"]??"");$hp=trim($_POST["no_hp"]??"");$instansi=trim($_POST["instansi"]??"");$alamat=trim($_POST["alamat"]??"");
 $pid=(int)($_POST["pegawai_id"]??0);$keperluan=trim($_POST["keperluan"]??"");
 if($nama!==""&&$pid>0&&$keperluan!==""){
  try{
   $pdo->beginTransaction();
   $s=$pdo->prepare("INSERT INTO tamu(nama_tamu,no_hp,instansi,alamat) VALUES(?,?,?,?)");
   $s->execute([$nama,$hp,$instansi,$alamat]);$tid=(int)$pdo->lastInsertId();
   $token=bin2hex(random_bytes(24));
   $s=$pdo->prepare("INSERT INTO kunjungan(tamu_id,pegawai_id,tanggal,jam_masuk,keperluan,status,qr_token) VALUES(?,?,CURDATE(),CURTIME(),?,'Menunggu',?)");
   $s->execute([$tid,$pid,$keperluan,$token]);
   $pdo->commit();$success=true;
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$error="Gagal menyimpan: ".$e->getMessage();}
 }else{$error="Nama, pegawai tujuan, dan keperluan wajib diisi.";}
}
$base=(isset($_SERVER["HTTPS"])&&$_SERVER["HTTPS"]!=="off"?"https":"http")."://".$_SERVER["HTTP_HOST"].rtrim(dirname($_SERVER["SCRIPT_NAME"]),"/");
include "includes/header.php";?>
<div class="row justify-content-center"><div class="col-lg-8"><div class="card shadow-sm"><div class="card-body p-4">
<h3>Registrasi Kunjungan Tamu</h3><p class="text-muted">Tamu mengisi data lalu mendapatkan QR Code unik.</p>
<?php if($error):?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif;?>
<?php if($success): $qr=$base."/proses_scan.php?token=".urlencode($token);?>
<div class="alert alert-success">Registrasi berhasil. Tunjukkan QR Code kepada petugas.</div>
<div class="text-center qr"><div id="qrcode" class="d-inline-block"></div><p class="mt-3"><b>Token:</b> <?=htmlspecialchars($token)?></p>
<button onclick="window.print()" class="btn btn-primary">Cetak QR</button> <a href="daftar_kunjungan.php" class="btn btn-secondary">Registrasi Baru</a></div>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script><script>new QRCode(document.getElementById("qrcode"),{text:<?=json_encode($qr)?>,width:280,height:280});</script>
<?php else:?>
<form method="post" class="row g-3"><div class="col-md-6"><label>Nama Tamu</label><input name="nama_tamu" class="form-control" required></div>
<div class="col-md-6"><label>No. HP</label><input name="no_hp" class="form-control"></div><div class="col-md-6"><label>Instansi</label><input name="instansi" class="form-control"></div><div class="col-md-6"><label>Alamat</label><input name="alamat" class="form-control"></div>
<div class="col-12"><label>Pegawai yang Ditemui</label><select name="pegawai_id" class="form-select" required><option value="">-- Pilih Pegawai --</option><?php foreach($pegawai as $p):?><option value="<?=$p["id"]?>"><?=htmlspecialchars($p["nama_pegawai"])?> - <?=htmlspecialchars($p["bagian"])?></option><?php endforeach;?></select></div>
<div class="col-12"><label>Keperluan</label><textarea name="keperluan" class="form-control" required></textarea></div><div><button class="btn btn-primary">Buat QR Kunjungan</button></div></form>
<?php endif;?></div></div></div></div><?php include "includes/footer.php";?>