CREATE DATABASE IF NOT EXISTS db_buku_tamu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_buku_tamu;

DROP TABLE IF EXISTS kunjungan;
DROP TABLE IF EXISTS tamu;
DROP TABLE IF EXISTS pegawai;
DROP TABLE IF EXISTS users;

CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(100) NOT NULL,
 username VARCHAR(50) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pegawai(
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama_pegawai VARCHAR(120) NOT NULL,
 nip VARCHAR(50),
 jabatan VARCHAR(100),
 bagian VARCHAR(100),
 no_hp VARCHAR(30),
 status ENUM('Aktif','Nonaktif') DEFAULT 'Aktif',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tamu(
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama_tamu VARCHAR(120) NOT NULL,
 no_hp VARCHAR(30),
 instansi VARCHAR(120),
 alamat TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kunjungan(
 id INT AUTO_INCREMENT PRIMARY KEY,
 tamu_id INT NOT NULL,
 pegawai_id INT NOT NULL,
 tanggal DATE NOT NULL,
 jam_masuk TIME NOT NULL,
 jam_keluar TIME NULL,
 keperluan TEXT NOT NULL,
 status ENUM('Menunggu','Berkunjung','Selesai') DEFAULT 'Menunggu',
 qr_token VARCHAR(64) NOT NULL UNIQUE,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_kt FOREIGN KEY(tamu_id) REFERENCES tamu(id) ON UPDATE CASCADE ON DELETE CASCADE,
 CONSTRAINT fk_kp FOREIGN KEY(pegawai_id) REFERENCES pegawai(id) ON UPDATE CASCADE ON DELETE CASCADE
);

INSERT INTO users(nama,username,password) VALUES('Administrator','admin','$2y$12$jGT7pUFVUqf7AO59r3.SG.Gx/lMneJgIoI0sc.jVmHz1gQ7T8c85G');
INSERT INTO pegawai(nama_pegawai,nip,jabatan,bagian,no_hp,status) VALUES
('Budi Santoso','198001012010011001','Kepala Bagian','Administrasi','081234567890','Aktif'),
('Siti Aminah','199002022015022002','Staff','Pelayanan','081234567891','Aktif'),
('Ahmad Fauzi','199105032018031003','Staff','Keuangan','081234567892','Aktif');
