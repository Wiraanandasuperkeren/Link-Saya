BUKU TAMU KANTOR + QR CODE - VERSI FIX

PENTING:
Versi ini memperbaiki error:
Unknown column 'xxxxxxxx' in 'field list'

Penyebabnya adalah token QR sebelumnya ditempel langsung ke SQL.
Versi ini menggunakan placeholder PDO (?) dan execute().

INSTALASI:
1. Extract folder "buku_tamu_kantor_QR_fixed" ke C:\xampp\htdocs\
2. Start Apache dan MySQL di XAMPP.
3. Buka http://localhost/phpmyadmin
4. Import:
   database/db_buku_tamu.sql
5. Buka:
   http://localhost/buku_tamu_kantor_QR_fixed/

LOGIN:
Username: admin
Password: admin123

ALUR:
1. Buka daftar_kunjungan.php
2. Tamu isi formulir.
3. Sistem membuat token QR unik.
4. QR ditampilkan.
5. Admin buka scan.php.
6. Scan QR.
7. Status otomatis menjadi Berkunjung.
8. Menu Kunjungan -> Check-out.

CATATAN:
SQL database pada file ini melakukan DROP TABLE agar struktur lama yang salah benar-benar diganti.
JANGAN import SQL ini jika database lama berisi data penting yang belum dibackup.

VERSI TAMU MUDAH: buka qr_kantor.php untuk mencetak QR utama kantor. QR tersebut membuka tamu.php.
