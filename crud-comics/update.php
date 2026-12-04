<?php
require 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id           = (int)$_POST['id'];
$kode_buku    = $_POST['kode_buku'];
$judul        = $_POST['judul'];
$penulis      = $_POST['penulis'];
$penerbit     = $_POST['penerbit'];
$tahun_terbit = $_POST['tahun_terbit'] !== '' ? (int)$_POST['tahun_terbit'] : null;
$stok         = (int)$_POST['stok'];

$stmt = $conn->prepare(
    "UPDATE " . TABEL . "
     SET kode_buku = ?, judul = ?, penulis = ?, penerbit = ?, tahun_terbit = ?, stok = ?
     WHERE id = ?"
);
$stmt->bind_param("ssssiii", $kode_buku, $judul, $penulis, $penerbit, $tahun_terbit, $stok, $id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
}
echo "Gagal mengubah data: " . $stmt->error;
