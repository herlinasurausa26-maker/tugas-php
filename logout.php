<?php
session_start();
session_destroy();

echo "<script>alert('Anda telah berhasil logout');</script>";
echo "<script>document.location.href='index.php';</script>";
?>