<?php
require 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$kode_buku    = $_POST['kode_buku'];
$judul        = $_POST['judul'];
$penulis      = $_POST['penulis'];
$penerbit     = $_POST['penerbit'];
$tahun_terbit = $_POST['tahun_terbit'] !== '' ? (int)$_POST['tahun_terbit'] : null;
$stok         = (int)$_POST['stok'];

$stmt = $conn->prepare(
    "INSERT INTO " . TABEL . " (kode_buku, judul, penulis, penerbit, tahun_terbit, stok)
     VALUES (?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param("ssssii", $kode_buku, $judul, $penulis, $penerbit, $tahun_terbit, $stok);

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
}
echo "Gagal menyimpan data: " . $stmt->error;
