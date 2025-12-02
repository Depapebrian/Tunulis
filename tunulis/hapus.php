<?php
include 'koneksi.php';

// Pastikan ID ada
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = $_GET['id'];

// Query hapus data
$query = "DELETE FROM pendaftaran WHERE id = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php?pesan=deleted");
    exit;
} else {
    echo "Gagal menghapus data.";
}
?>