<?php
require "config/database.php";
$token=trim($_GET["token"]??"");$msg="Token tidak ditemukan.";$type="danger";$r=null;
if($token!==""){
$s=$pdo->prepare("SELECT k.*,t.nama_tamu,t.instansi,p.nama_pegawai,p.bagian FROM kunjungan k JOIN tamu t ON t.id=k.tamu_id JOIN pegawai p ON p.id=k.pegawai_id WHERE k.qr_token=? LIMIT 1");
$s->execute([$token]);$r=$s->fetch();
if(!$r)$msg="QR Code tidak valid.";
elseif($r["status"]==="Selesai"){$msg="Kunjungan sudah selesai.";$type="warning";}
elseif($r["status"]==="Berkunjung"){$msg="Tamu sudah check-in.";$type="info";}
else{$pdo->prepare("UPDATE kunjungan SET status='Berkunjung',jam_masuk=CURTIME() WHERE id=?")->execute([$r["id"]]);$msg="Check-in berhasil.";$type="success";}
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Hasil Scan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light"><div class="container py-5"><div class="card shadow mx-auto" style="max-width:600px"><div class="card-body p-5 text-center"><h2>Hasil Scan</h2><div class="alert alert-<?=$type?>"><?=htmlspecialchars($msg)?></div><?php if($r):?><p><b>Tamu:</b> <?=htmlspecialchars($r["nama_tamu"])?><br><b>Instansi:</b> <?=htmlspecialchars($r["instansi"]??"")?><br><b>Pegawai:</b> <?=htmlspecialchars($r["nama_pegawai"])?></p><?php endif;?><a href="scan.php" class="btn btn-primary">Scan Lagi</a></div></div></div></body></html>