
-- Database: general_affair
-- CREATE DATABASE general_affair CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE general_affair;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  full_name VARCHAR(150) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert user contoh: topa / admin123
INSERT INTO users (id, username, full_name, password, role, created_at) 
VALUES (6, 'topa', 'Administrator', '$2y$10$e0NRZlWQ3z7L4G5uJ3y5fuD9bVhQ6pN/A1IYjKjWzSOV7eQ1Zbc1K', 'admin', CURRENT_TIMESTAMP())
ON DUPLICATE KEY UPDATE
username = VALUES(username),
full_name = VALUES(full_name),
password = VALUES(password),
role = VALUES(role);

CREATE TABLE IF NOT EXISTS perawatan_ac (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_ac VARCHAR(150) NOT NULL,
  tanggal DATE NOT NULL,
  lokasi ENUM('itds','hrga','fa','sas','sls','mkt','Director','srikandi','gatotkaca','arjuna','recepsionst','ug','gdg','bizpark','bizpark1','bizpark2') NOT NULL DEFAULT 'bizpark',
  status ENUM('Selesai','Belum','On Process') NOT NULL DEFAULT 'Belum',
  petugas VARCHAR(150) NOT NULL,
  keterangan TEXT,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS perawatan_kendaraan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kendaraan VARCHAR(150) NOT NULL,
  no_polisi VARCHAR(50) NOT NULL,
  tanggal_service DATE NOT NULL,
  biaya_service DECIMAL(12) NOT NULL DEFAULT 0,
  kilometer INT NOT NULL DEFAULT 0,
  petugas VARCHAR(150) NOT NULL,
  keterangan TEXT,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS permintaan_barang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pemohon VARCHAR(150) NOT NULL,
  permintaan_barang VARCHAR(200) NOT NULL,
  jumlah INT NOT NULL DEFAULT 1,
  biaya DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  tanggal DATE NOT NULL,
  keterangan TEXT,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS kebersihan_area (
  id INT AUTO_INCREMENT PRIMARY KEY,
  lokasi VARCHAR(200) NOT NULL,
  tanggal DATE NOT NULL,
  petugas VARCHAR(150) NOT NULL,
  keterangan TEXT,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS perawatan_furniture (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_barang VARCHAR(200) NOT NULL,
  tanggal_perbaikan DATE NOT NULL,
  biaya_service DECIMAL(12,2) NOT NULL DEFAULT 0,
  petugas VARCHAR(150) NOT NULL,
  keterangan TEXT,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE mobil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal_pinjam DATE,
    nama_pemohon VARCHAR(100),
    no_polisi VARCHAR(50),
    divisi VARCHAR(50),
    driver VARCHAR(50),
    keterangan TEXT
);

CREATE TABLE ruangan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_peminjam VARCHAR(100),
    tanggal DATE,
    jam TIME,
    jam_selesai TIME,
    divisi VARCHAR(50),
    ruangan VARCHAR(50),
    keperluan TEXT
);