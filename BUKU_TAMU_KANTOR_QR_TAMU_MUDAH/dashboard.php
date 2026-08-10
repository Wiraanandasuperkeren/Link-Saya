<?php
require "config/auth.php"; require "config/database.php"; $page_title="Dashboard";
$totalTamu=$pdo->query("SELECT COUNT(*) FROM tamu")->fetchColumn();
$totalPegawai=$pdo->query("SELECT COUNT(*) FROM pegawai WHERE status='Aktif'")->fetchColumn();
$hariIni=$pdo->query("SELECT COUNT(*) FROM kunjungan WHERE tanggal=CURDATE()")->fetchColumn();
$sedang=$pdo->query("SELECT COUNT(*) FROM kunjungan WHERE status='Berkunjung'")->fetchColumn();
include "includes/header.php";
?>
<div class="row g-3 mb-4">
<?php foreach([["Total Tamu",$totalTamu],["Pegawai Aktif",$totalPegawai],["Kunjungan Hari Ini",$hariIni],["Sedang Berkunjung",$sedang]] as $s):?>
<div class="col-md-3"><div class="card shadow-sm"><div class="card-body"><small class="text-muted"><?=$s[0]?></small><h2><?=$s[1]?></h2></div></div></div>
<?php endforeach;?>
</div>
<div class="card shadow-sm"><div class="card-body">
<h5>Menu Cepat</h5>
<a class="btn btn-primary me-2" href="daftar_kunjungan.php">Buat QR Kunjungan</a>
<a class="btn btn-success" href="scan.php">Scan QR Tamu</a>
</div></div>
<?php include "includes/footer.php"; ?>
