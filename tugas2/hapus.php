<?php
include 'koneksi.php';

$id = $_GET['ID'];

$sql = "DELETE FROM baju WHERE ID = $id";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Data baju berhasil dihapus'); window.location.href='aksi.php';</script>";
} else {
    echo "Error: " . $conn->error;
    echo "<br><a href='aksi.php'>Kembali</a>";
}

$conn->close();
?>