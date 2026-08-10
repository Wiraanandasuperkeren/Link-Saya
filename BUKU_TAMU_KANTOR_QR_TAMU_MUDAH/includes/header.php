<?php if (!isset($page_title)) $page_title="Buku Tamu Kantor"; ?>
<!doctype html><html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($page_title) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
body{background:#f5f7fb}.sidebar{min-height:100vh;background:#172554;width:240px}.sidebar a{display:block;color:#dbeafe;text-decoration:none;padding:12px 18px}.sidebar a:hover{background:#1e3a8a;color:#fff}.content{min-height:100vh}.card{border:0}.qr img{max-width:280px}
</style></head><body><div class="d-flex">
<aside class="sidebar d-none d-md-block">
<div class="p-4 text-white"><h5><i class="bi bi-qr-code"></i> Buku Tamu</h5><small>Sistem Informasi Kantor</small></div>
<a href="dashboard.php">Dashboard</a><a href="pegawai.php">Data Pegawai</a><a href="tamu.php">Data Tamu</a>
<a href="kunjungan.php">Kunjungan</a><a href="scan.php">Scan QR Tamu</a><a href="laporan.php">Laporan</a><a href="logout.php">Logout</a>
</aside><main class="content flex-grow-1"><nav class="navbar bg-white shadow-sm px-3">
<span class="navbar-brand"><?= htmlspecialchars($page_title) ?></span><span class="text-muted"><?= htmlspecialchars($_SESSION["admin_nama"]??"Admin") ?></span>
</nav><div class="container-fluid p-4">
