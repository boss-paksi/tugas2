<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$jenis = $_POST['etalase'];
$warna = $_POST['warna'];
$ukuran = $_POST['ukuran'];
$alamat = $_POST['alamat'];

$sql = "INSERT INTO baju (nama, etalase, warna, ukuran, alamat) VALUES ('$nama', '$jenis', '$warna', '$ukuran', '$alamat')";

if ($conn->query($sql) === TRUE) {
    // echo "Data baju berhasil disimpan";
    // echo "<br><a href='home.php'>Menu Utama</a> | <a href='aksi.php'>Lihat Data Kucing</a> | <a href='form.php'>Tambah Lagi</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baju Pedia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="salinandesain.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"></a>
    <img src="logo baju pedia.png.png" alt="Logo" width="100" class="d-inline-block align-text-top">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav" >
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link navlink1 me-2" aria-current="page" href="home.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link navlink2" href="form.php">Order</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
    <div class="container" style="margin-top: 50px;width: 900px; height: 500px; background-color: green;">
        <table border="1">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Etalase</th>
            <th>Warna</th>
            <th>Ukuran</th>
            <th>Alamat</th>
        </tr>
        <?php
        include 'koneksi.php';
        $sqli = "SELECT * FROM baju";
        $result = $conn->query($sqli);
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".$row['ID']."</td>";
                echo "<td>".$row['nama']."</td>";
                echo "<td>".$row['etalase']."</td>";
                echo "<td>".$row['warna']."</td>";
                echo "<td>".$row['ukuran']."</td>";
                echo "<td>".$row['alamat']."</td>";
                echo "<td> <button class='btn btn-primary text-light'> <a  href='edit.php?id= ".$row['ID']."'>Edit</a> </button> | 
                           <button class='btn btn-danger text-light'><a href='hapus.php?id=".$row['ID']."'>Hapus</a> </button></td>";
                echo "</tr>";
            }
        }
        ?>
    </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
            integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
            crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>
</body>
</html>