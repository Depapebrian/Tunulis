<?php
include 'koneksi.php';

// Cek apakah form disubmit
if(isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];
    $keahlian = $_POST['keahlian'];
    $email = $_POST['email'];
    $nomor = $_POST['nomor'];

    // Insert data ke database
    $query = "INSERT INTO pendaftar (nama, umur, keahlian, email, nomor) 
              VALUES ('$nama', '$umur', '$keahlian', '$email', '$nomor')";

    if($koneksi->query($query)) 
  echo "<script>alert('Data berhasil ditambahkan!'); window.location='index.php';</script>"}
     else 
     echo "Error:" . $koneksi
    }
      