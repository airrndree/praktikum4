<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}

// INSERT
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];

    mysqli_query($conn, "INSERT INTO data_barang VALUES('', '$nama', '$harga')");
}

// DELETE
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM data_barang WHERE id='$id'");
}

$data = mysqli_query($conn, "SELECT * FROM data_barang");
?>

<!DOCTYPE html>
<html>
<head>
<style>
.bg-hydrangea-white { background-color: #e6e6fa71;}
.text-hydrangea-purple { color: #9370DB; }

.container {
    width: 500px;
    margin: 50px auto;
}
table {
    width: 100%;
}
</style>
</head>
<body class="bg-hydrangea-white">

<div class="container">
    <h2 class="text-hydrangea-purple">Dashboard</h2>

    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Barang" required>
        <input type="number" name="harga" placeholder="Harga" required>
        <button name="tambah">Tambah</button>
    </form>

    <br>

    <table border="1">
        <tr>
            <th>Nama</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $row['nama_barang']; ?></td>
            <td><?= $row['harga']; ?></td>
            <td>
                <a href="?hapus=<?= $row['id']; ?>">Hapus</a>
            </td>
        </tr>
        <?php } ?>

    </table>

    <br>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>