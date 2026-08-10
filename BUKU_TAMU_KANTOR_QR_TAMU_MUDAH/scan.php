<?php require "config/auth.php";$page_title="Scan QR Tamu";include "includes/header.php";?>
<div class="row justify-content-center"><div class="col-lg-7"><div class="card shadow-sm"><div class="card-body"><h4>Scan QR Code Tamu</h4><p>Arahkan kamera ke QR Code.</p><div id="reader"></div><div id="result" class="mt-3"></div></div></div></div></div>
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script><script>
function ok(text){if(text.indexOf("proses_scan.php")!==-1){location.href=text}else{document.getElementById("result").innerHTML='<div class="alert alert-danger">QR tidak dikenali.</div>';}}
function bad(e){}
new Html5QrcodeScanner("reader",{fps:10,qrbox:{width:250,height:250}},false).render(ok,bad);
</script><?php include "includes/footer.php";?>