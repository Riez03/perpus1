-- Database: perpustakaan_kota
CREATE DATABASE IF NOT EXISTS perpustakaan_kota;
USE perpustakaan_kota;

-- Table: admin (dengan kerentanan)
CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);

-- Table: anggota (dengan kerentanan)
CREATE TABLE anggota (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT,
    telepon VARCHAR(15),
    email VARCHAR(100)
);

-- Table: buku (dengan kerentanan)
CREATE TABLE buku (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(200) NOT NULL,
    penulis VARCHAR(100),
    penerbit VARCHAR(100),
    tahun_terbit INT,
    stok INT DEFAULT 0
);

-- Table: peminjaman (dengan kerentanan)
CREATE TABLE peminjaman (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_anggota INT,
    id_buku INT,
    tanggal_pinjam DATE,
    tanggal_kembali DATE,
    status ENUM('dipinjam', 'dikembalikan') DEFAULT 'dipinjam',
    FOREIGN KEY (id_anggota) REFERENCES anggota(id),
    FOREIGN KEY (id_buku) REFERENCES buku(id)
);

-- Insert data admin (password: admin123)
INSERT INTO admin (username, password) VALUES 
('admin', 'admin123'),
('petugas', 'petugas123');

-- Insert data anggota
INSERT INTO anggota (nama, alamat, telepon, email) VALUES 
('Budi Santoso', 'Jl. Merdeka No. 10', '081234567890', 'budi@email.com'),
('Siti Aisyah', 'Jl. Sudirman No. 25', '081298765432', 'siti@email.com'),
('Ahmad Wijaya', 'Jl. Gatot Subroto No. 5', '081312345678', 'ahmad@email.com');

-- Insert data buku
INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) VALUES 
('Pemrograman PHP', 'Andi Prasetyo', 'Informatika', 2020, 5),
('Database MySQL', 'Budi Raharjo', 'Penerbit Erlangga', 2019, 3),
('Keamanan Jaringan', 'Citra Dewi', 'Pustaka Ilmu', 2021, 2),
('Web Development', 'Dedi Kurniawan', 'Media Komputindo', 2022, 4);

-- Insert data peminjaman
INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali, status) VALUES 
(1, 1, '2024-01-10', '2024-01-20', 'dikembalikan'),
(2, 3, '2024-02-01', '2024-02-15', 'dipinjam'),
(1, 2, '2024-02-05', '2024-02-25', 'dipinjam');