CREATE DATABASE IF NOT EXISTS koperasi_sekolah;
USE koperasi_sekolah;

DROP TABLE IF EXISTS detail_jual;
DROP TABLE IF EXISTS bayar;
DROP TABLE IF EXISTS jual;
DROP TABLE IF EXISTS barang;
DROP TABLE IF EXISTS kategori_barang;
DROP TABLE IF EXISTS petugas_koperasi;
DROP TABLE IF EXISTS siswa;
DROP TABLE IF EXISTS user;

CREATE TABLE user (
  id_user VARCHAR(10) PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE petugas_koperasi (
  id_petugas VARCHAR(10) PRIMARY KEY,
  nama_petugas VARCHAR(100) NOT NULL,
  no_hp VARCHAR(20),
  id_user VARCHAR(10),
  FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE siswa (
  id_siswa VARCHAR(10) PRIMARY KEY,
  nama_siswa VARCHAR(100) NOT NULL,
  angkatan INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE kategori_barang (
  id_kategori VARCHAR(10) PRIMARY KEY,
  nama_barang VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE barang (
  id_barang VARCHAR(10) PRIMARY KEY,
  nama_barang VARCHAR(100) NOT NULL,
  harga DECIMAL(12,2) NOT NULL,
  satuan VARCHAR(50) NOT NULL,
  id_kategori VARCHAR(10),
  FOREIGN KEY (id_kategori) REFERENCES kategori_barang(id_kategori) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE jual (
  id_jual VARCHAR(10) PRIMARY KEY,
  id_siswa VARCHAR(10),
  id_petugas VARCHAR(10),
  tanggal_jual DATE NOT NULL,
  grand_total DECIMAL(12,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE SET NULL ON UPDATE CASCADE,
  FOREIGN KEY (id_petugas) REFERENCES petugas_koperasi(id_petugas) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE bayar (
  id_bayar VARCHAR(10) PRIMARY KEY,
  id_jual VARCHAR(10) NOT NULL,
  metode_bayar ENUM('QRIS','Tunai') NOT NULL,
  nominal_bayar DECIMAL(12,2) NOT NULL DEFAULT 0,
  kembalian DECIMAL(12,2) NOT NULL DEFAULT 0,
  status_bayar ENUM('Diproses','Selesai','Dibatalkan') NOT NULL DEFAULT 'Diproses',
  tanggal_bayar DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_jual) REFERENCES jual(id_jual) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE detail_jual (
  id_detail VARCHAR(10) PRIMARY KEY,
  id_jual VARCHAR(10) NOT NULL,
  id_bayar VARCHAR(10) NULL,
  id_barang VARCHAR(10),
  id_kategori VARCHAR(10),
  quantity_barang INT NOT NULL,
  harga_satuan DECIMAL(12,2) NOT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (id_jual) REFERENCES jual(id_jual) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (id_bayar) REFERENCES bayar(id_bayar) ON DELETE SET NULL ON UPDATE CASCADE,
  FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE SET NULL ON UPDATE CASCADE,
  FOREIGN KEY (id_kategori) REFERENCES kategori_barang(id_kategori) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO user VALUES ('U001','admin','admin123');
INSERT INTO petugas_koperasi VALUES ('P001','Admin Koperasi','081234567890','U001');
INSERT INTO siswa VALUES ('S001','Davina Arthamevia',2024),('S002','Nailah Aulia',2024),('S003','Okta Yuliana',2024);
INSERT INTO kategori_barang VALUES ('K001','Alat Tulis'),('K002','Makanan'),('K003','Minuman');
INSERT INTO barang VALUES
('B001','Pulpen',5000,'pcs','K001'),
('B002','Pensil',3000,'pcs','K001'),
('B003','Buku Tulis',7000,'pcs','K001'),
('B004','Roti',6000,'pcs','K002'),
('B005','Air Mineral',4000,'botol','K003');
