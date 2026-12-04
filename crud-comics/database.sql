CREATE DATABASE IF NOT EXISTS db_comic;
USE db_comic;

CREATE TABLE buku_195 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_buku VARCHAR(20) NOT NULL,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100),
    tahun_terbit YEAR,
    stok INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO buku_195 (kode_buku, judul, penulis, penerbit, tahun_terbit, stok) VALUES
('BK-001', 'Civil War', 'Mark Millar', 'Marvel Comic', 2006, 4),
('BK-002', 'The Infinity Gauntlet', 'Jim Starlin', 'Marvel Comic', 1991, 3),
('BK-003', 'Batman: The Killing Joke', 'Alan Moore', 'DC Comics', 1988, 7),
('BK-004', 'Watchmen', 'Alan Moore', 'DC Comics', 1986, 6);
