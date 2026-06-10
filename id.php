<?php
//pmb = penerimaan mahasiswa baru
$host = "localhost";
$username = "root";
$password = "";
$dbname = "db_siswa";

//variabel untuk menyimpan koneksi
// buat manggil yang di atas itu dah keh, sesuaikan
$conn = mysqli_connect($host, $username, $password, $dbname);

//kode ini berfungsi untuk memberitahu apakah koneksi database berhasil  atau gagal
//jika gagal
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "koneksi berhasil";


?>