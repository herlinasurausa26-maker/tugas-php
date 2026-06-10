<?php
include 'id.php';

// Cek apakah ID ada
if (!isset($_GET['id'])) {
    header("Location: tampilkan.php");
    exit;
}

$id = $_GET['id'];

// Hapus data dari database
$query = "DELETE FROM users WHERE id = $id";
$result = mysqli_query($conn, $query);

// Redirect dengan pesan
if ($result) {
    header("Location: tampilkan.php?pesan=hapus");
} else {
    echo "Data Gagal Dihapus!";
}
?>