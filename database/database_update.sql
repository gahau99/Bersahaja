-- Update database Bersahaja untuk fitur kelas & komentar

CREATE TABLE IF NOT EXISTS ba_materi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_kelas INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    file_upload VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kelas) REFERENCES ba_kelas(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS ba_komentar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_kelas INT NOT NULL,
    id_user INT NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kelas) REFERENCES ba_kelas(id) ON DELETE CASCADE,
    FOREIGN KEY (id_user) REFERENCES ba_users(id) ON DELETE CASCADE
);
