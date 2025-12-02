<?php
include 'koneksi.php';

// --- Ambil ID dari URL ---
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = $_GET['id'];

// --- Ambil data lama dari database berdasarkan ID ---
$query = "SELECT * FROM pendaftar WHERE id = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Data tidak ditemukan.");
}

$data = $result->fetch_assoc();

// --- Jika form disubmit ---
if (isset($_POST['submit'])) {
    $nama       = $_POST['nama'];
    $umur       = $_POST['umur'];
    $keahlian   = $_POST['keahlian'];
    $pengalaman = $_POST['pengalaman'];
    $email      = $_POST['email'];
    $nomor      = $_POST['nomor'];
    $alamat     = $_POST['alamat'];

    $queryUpdate = "UPDATE pendaftar SET 
        nama = ?, 
        umur = ?, 
        keahlian = ?, 
        pengalaman = ?, 
        email = ?, 
        nomor = ?, 
        alamat = ? 
        WHERE id = ?";

    $stmtUpdate = $koneksi->prepare($queryUpdate);
    $stmtUpdate->bind_param(
        "sisssssi",
        $nama,
        $umur,
        $keahlian,
        $pengalaman,
        $email,
        $nomor,
        $alamat,
        $id
    );

    if ($stmtUpdate->execute()) {
        header("Location: index.php?pesan=updated");
        exit;
    } else {
        echo "Gagal mengupdate data.";
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <style>
body {
    background-image: url('img/Blackwater.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 100vh;
    margin: 0;
}
</style>
    <meta charset="UTF-8">
    <title>Edit Data Pendaftaran PMC</title>

    <style>
        body {
            font-family: Arial;
            background: #0d0d0d;
            color: white;
            padding: 20px;
        }

        form {
            width: 400px;
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 10px;
        }

        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: none;
        }

        button {
            padding: 10px 15px;
            background: #00c853;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<h2>Edit Data Pendaftar PMC</h2>

<form method="POST">
    <label>Nama</label>
    <input type="text" name="nama" value="<?= $data['nama']; ?>" required>

    <label>Umur</label>
    <input type="number" name="umur" value="<?= $data['umur']; ?>" required>

    <label>Keahlian</label>
    <input type="text" name="keahlian" value="<?= $data['keahlian']; ?>" required>

    <label>Pengalaman</label>
    <textarea name="pengalaman" required><?= $data['pengalaman']; ?></textarea>

    <label>Email</label>
    <input type="email" name="email" value="<?= $data['email']; ?>" required>