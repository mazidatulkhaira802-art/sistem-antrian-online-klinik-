CREATE DATABASE IF NOT EXISTS db_klinik_antrian;
USE db_klinik_antrian;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  no_hp VARCHAR(20) DEFAULT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','pasien') NOT NULL DEFAULT 'pasien',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS poli (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_poli VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS dokter (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_dokter VARCHAR(100) NOT NULL,
  poli_id INT NOT NULL,
  jadwal VARCHAR(100) DEFAULT 'Senin - Jumat',
  FOREIGN KEY (poli_id) REFERENCES poli(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS antrian (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  poli_id INT NOT NULL,
  dokter_id INT NOT NULL,
  nomor_antrian VARCHAR(20) NOT NULL,
  tanggal DATE NOT NULL,
  status ENUM('Menunggu','Dipanggil','Dilayani','Selesai','Batal') DEFAULT 'Menunggu',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (poli_id) REFERENCES poli(id),
  FOREIGN KEY (dokter_id) REFERENCES dokter(id)
);

INSERT INTO poli (nama_poli)
SELECT 'Poli Umum' WHERE NOT EXISTS (SELECT 1 FROM poli WHERE nama_poli='Poli Umum');
INSERT INTO poli (nama_poli)
SELECT 'Poli Gigi' WHERE NOT EXISTS (SELECT 1 FROM poli WHERE nama_poli='Poli Gigi');
INSERT INTO poli (nama_poli)
SELECT 'Poli Anak' WHERE NOT EXISTS (SELECT 1 FROM poli WHERE nama_poli='Poli Anak');
INSERT INTO poli (nama_poli)
SELECT 'Poli Kandungan' WHERE NOT EXISTS (SELECT 1 FROM poli WHERE nama_poli='Poli Kandungan');
INSERT INTO poli (nama_poli)
SELECT 'Poli Penyakit Dalam' WHERE NOT EXISTS (SELECT 1 FROM poli WHERE nama_poli='Poli Penyakit Dalam');

INSERT INTO dokter (nama_dokter,poli_id,jadwal)
SELECT 'dr. Andi Saputra', id, 'Senin - Jumat' FROM poli WHERE nama_poli='Poli Umum'
AND NOT EXISTS (SELECT 1 FROM dokter WHERE nama_dokter='dr. Andi Saputra');
INSERT INTO dokter (nama_dokter,poli_id,jadwal)
SELECT 'drg. Siti Aminah', id, 'Senin - Sabtu' FROM poli WHERE nama_poli='Poli Gigi'
AND NOT EXISTS (SELECT 1 FROM dokter WHERE nama_dokter='drg. Siti Aminah');
INSERT INTO dokter (nama_dokter,poli_id,jadwal)
SELECT 'dr. Budi Santoso', id, 'Senin - Jumat' FROM poli WHERE nama_poli='Poli Anak'
AND NOT EXISTS (SELECT 1 FROM dokter WHERE nama_dokter='dr. Budi Santoso');
