<?php
require "config/auth.php";require "config/database.php";$page_title="Data Pegawai";
if(isset($_GET["hapus"])){$pdo->prepare("DELETE FROM pegawai WHERE id=?")->execute([(int)$_GET["hapus"]]);header("Location: pegawai.php");exit;}
if($_SERVER["REQUEST_METHOD"]==="POST"){
$id=(int)($_POST["id"]??0);$v=[trim($_POST["nama_pegawai"]),trim($_POST["nip"]),trim($_POST["jabatan"]),trim($_POST["bagian"]),trim($_POST["no_hp"]),$_POST["status"]];
if($id)$pdo->prepare("UPDATE pegawai SET nama_pegawai=?,nip=?,jabatan=?,bagian=?,no_hp=?,status=? WHERE id=?")->execute([...$v,$id]);
else $pdo->prepare("INSERT INTO pegawai(nama_pegawai,nip,jabatan,bagian,no_hp,status) VALUES(?,?,?,?,?,?)")->execute($v);
header("Location: pegawai.php");exit;}
$data=$pdo->query("SELECT * FROM pegawai ORDER BY id DESC")->fetchAll();include "includes/header.php";?>
<div class="card shadow-sm mb-4"><div class="card-body"><h5>Tambah Pegawai</h5><form method="post" class="row g-2">
<div class="col-md-6"><input name="nama_pegawai" class="form-control" placeholder="Nama pegawai" required></div><div class="col-md-3"><input name="nip" class="form-control" placeholder="NIP"></div><div class="col-md-3"><input name="no_hp" class="form-control" placeholder="No HP"></div>
<div class="col-md-4"><input name="jabatan" class="form-control" placeholder="Jabatan"></div><div class="col-md-4"><input name="bagian" class="form-control" placeholder="Bagian"></div><div class="col-md-4"><select name="status" class="form-select"><option>Aktif</option><option>Nonaktif</option></select></div>
<div><button class="btn btn-primary">Simpan</button></div></form></div></div>
<div class="card shadow-sm"><div class="card-body"><table class="table"><thead><tr><th>Nama</th><th>NIP</th><th>Jabatan</th><th>Bagian</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($data as $r):?><tr><td><?=htmlspecialchars($r["nama_pegawai"])?></td><td><?=htmlspecialchars($r["nip"])?></td><td><?=htmlspecialchars($r["jabatan"])?></td><td><?=htmlspecialchars($r["bagian"])?></td><td><?=$r["status"]?></td><td><a class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')" href="?hapus=<?=$r["id"]?>">Hapus</a></td></tr><?php endforeach;?>
</tbody></table></div></div><?php include "includes/footer.php";?>