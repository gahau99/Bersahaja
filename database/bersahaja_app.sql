-- Database: bersahaja_app
CREATE DATABASE IF NOT EXISTS bersahaja_app;
USE bersahaja_app;

-- Table: ba_users
CREATE TABLE IF NOT EXISTS ba_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('guru','siswa') NOT NULL DEFAULT 'siswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: ba_kelas
CREATE TABLE IF NOT EXISTS ba_kelas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    kode_kelas VARCHAR(10) NOT NULL UNIQUE,
    id_guru INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_guru) REFERENCES ba_users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: ba_kelas_siswa
CREATE TABLE IF NOT EXISTS ba_kelas_siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_kelas INT NOT NULL,
    id_siswa INT NOT NULL,
    FOREIGN KEY (id_kelas) REFERENCES ba_kelas(id) ON DELETE CASCADE,
    FOREIGN KEY (id_siswa) REFERENCES ba_users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: ba_tugas
CREATE TABLE IF NOT EXISTS ba_tugas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_kelas INT NOT NULL,
    judul_tugas VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    deadline DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kelas) REFERENCES ba_kelas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: ba_tugas_pengumpulan
CREATE TABLE IF NOT EXISTS ba_tugas_pengumpulan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_tugas INT NOT NULL,
    id_siswa INT NOT NULL,
    file_upload VARCHAR(255),
    nilai VARCHAR(5) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_tugas) REFERENCES ba_tugas(id) ON DELETE CASCADE,
    FOREIGN KEY (id_siswa) REFERENCES ba_users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dummy Data
INSERT INTO ba_users (nama, email, password, role) VALUES
('Budi Guru', 'guru@bersahaja.com', '$2y$10$abcdefghijklmnopqrstuv', 'guru')
ON DUPLICATE KEY UPDATE email=email;

INSERT INTO ba_users (nama, email, password, role) VALUES
('Siti Siswa', 'siswa@bersahaja.com', '$2y$10$abcdefghijklmnopqrstuv', 'siswa')
ON DUPLICATE KEY UPDATE email=email;

INSERT INTO ba_kelas (nama_kelas, deskripsi, kode_kelas, id_guru) VALUES
('Matematika X IPA', 'Dasar-dasar Aljabar', 'ABC123', 1)
ON DUPLICATE KEY UPDATE kode_kelas=kode_kelas;

INSERT INTO ba_kelas_siswa (id_kelas, id_siswa) VALUES (1, 2)
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO ba_tugas (id_kelas, judul_tugas, deskripsi, deadline) VALUES
(1, 'PR Aljabar', 'Kerjakan soal halaman 10-12', '2025-08-25')
ON DUPLICATE KEY UPDATE id=id;
