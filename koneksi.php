<?php
$conn = mysqli_connect("localhost", "root", "", "tugas_web");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// TEST KONEKSI
if ($conn) {
    echo "Koneksi berhasil";
}
?>