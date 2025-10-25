<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$jenis = $_POST['etalase'];
$warna = $_POST['warna'];
$ukuran = $_POST['ukuran'];
$alamat = $_POST['alamat'];

$sql = "INSERT INTO baju (nama, etalase, warna, ukuran, alamat) VALUES ('$nama', '$jenis', '$warna', '$ukuran', '$alamat')";

if ($conn->query($sql) === TRUE) {
    echo "Data baju berhasil disimpan";
    echo "<br><a href='home.php'>Menu Utama</a> | <a href='aksi.php'>Lihat Data Kucing</a> | <a href='form.php'>Tambah Lagi</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>