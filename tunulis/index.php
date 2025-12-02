<?php
include 'koneksi.php';

// Proses Tambah / Update
if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];
    $keahlian = $_POST['keahlian'];
    $email = $_POST['email'];
    $nomor = $_POST['nomor'];

    if(!empty($_POST['id'])) {
        $id = $_POST['id'];
        $koneksi->query("UPDATE pendaftaran SET 
            nama='$nama',
            umur='$umur',
            keahlian='$keahlian',
            email='$email',
            nomor='$nomor'
            WHERE id='$id'");
    } else {
        $koneksi->query("INSERT INTO pendaftaran (nama, umur, keahlian, email, nomor)
            VALUES ('$nama','$umur','$keahlian','$email','$nomor')");
    }
    header("Location: index.php");
    exit;
}

// Proses Hapus
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $koneksi->query("DELETE FROM pendaftaran WHERE id='$id'");
    header("Location: index.php");
    exit;
}

// Ambil data untuk edit
$editData = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $result = $koneksi->query("SELECT * FROM pendaftaran WHERE id='$id'");
    $editData = $result->fetch_assoc();
}

// Ambil semua data
$result = $koneksi->query("SELECT * FROM pendaftaran ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pendaftar Tunulis</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('img/Blackwater.jpg') center/cover no-repeat;
            color: #fff;
            padding: 20px;
        }
        h2 { margin-bottom: 15px; }
        form {
            background: rgba(0,0,0,0.6);
            padding: 15px;
            border-radius: 10px;
            max-width: 400px;
            margin-bottom: 20px;
        }
        form input, form button {
            display: block;
            width: 100%;
            padding: 8px;
            margin: 5px 0 10px 0;
            border-radius: 5px;
            border: none;
        }
        form button {
            background-color: #00c853;
            color: #fff;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(0,0,0,0.5);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 10px;
            border: 1px solid #fff;
            text-align: center;
        }
        th { background: rgba(0,0,0,0.7); }
        a { color: #00c853; text-decoration: none; }
    </style>
</head>
<body>

<h2><?= $editData ? "Edit Pendaftar" : "Tambah Pendaftar"; ?></h2>
<form method="post">
    <?php if($editData): ?>
        <input type="hidden" name="id" value="<?= $editData['id']; ?>">
    <?php endif; ?>
    <input type="text" name="nama" placeholder="Nama" value="<?= $editData['nama'] ?? ''; ?>" required>
    <input type="number" name="umur" placeholder="Umur" value="<?= $editData['umur'] ?? ''; ?>" required>
    <input type="text" name="keahlian" placeholder="Keahlian" value="<?= $editData['keahlian'] ?? ''; ?>" required>
    <input type="email" name="email" placeholder="Email" value="<?= $editData['email'] ?? ''; ?>" required>
    <input type="text" name="nomor" placeholder="Nomor" value="<?= $editData['nomor'] ?? ''; ?>" required>
    <button type="submit" name="submit"><?= $editData ? "Update" : "Submit"; ?></button>
    <?php if($editData): ?><a href="index.php" style="margin-top:5px; display:inline-block;">Batal</a><?php endif; ?>
</form>

<h2>Data Pendaftar</h2>
<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Umur</th>
        <th>Keahlian</th>
        <th>Email</th>
        <th>Nomor</th>
        <th>Aksi</th>
    </tr>
    <?php $no=1; while($row=$result->fetch_assoc()): ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['umur']; ?></td>
        <td><?= $row['keahlian']; ?></td>
        <td><?= $row['email']; ?></td>
        <td><?= $row['nomor']; ?></td>
        <td>
            <a href="?edit=<?= $row['id']; ?>">Edit</a> | 
            <a href="?hapus=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>