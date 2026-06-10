<!DOCTYPE html>
<html>
<head>
    <title>Halaman Registrasi</title>
</head>
<body>

    <h1>Halaman Registrasi Pengelola</h1>
    <p>Silahkan isi form berikut!</p>

    <table>
        <form action="" method="POST">
            <tr>
                <td><label for="username">Username</label></td>
                <td><input type="text" name="username" id="username"></td>
            </tr>

            <tr>
                <td><label for="password">Kata Sandi</label></td>
                <td><input type="password" name="password" id="password"></td>
            </tr>

            <tr>
                <td><label for="confirm-password">Konfirmasi Kata Sandi</label></td>
                <td><input type="password" name="confirm-password" id="confirm-password"></td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <button type="submit" name="register">Registrasi</button>
                    <button type="button"
                        onclick="document.location.href='index.php'">
                        Batal
                    </button>
                </td>
            </tr>
        </form>
    </table>

<?php
// menyisipkan file koneksi.php
require_once('id.php');

if (isset($_POST['register'])) {
    $username = strtolower(trim($_POST['username']));
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm  = isset($_POST['confirm-password']) ? $_POST['confirm-password'] : '';

    // cek username sudah ada atau belum (prepared statement)
    $stmt = mysqli_prepare($koneksi, "SELECT id FROM tbl_user WHERE username = ?");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        echo "<script>alert('username sudah terdaftar');</script>";
    } else {
        mysqli_stmt_close($stmt);

        // cek kesesuaian password
        if ($password !== $confirm) {
            echo "<script>alert('Konfirmasi Password tidak sesuai');</script>";
        } else {
            // enkripsi password
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            // tambahkan akun pengguna ke tabel tbl_user (prepared statement)
            $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_user (username, password) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, 'ss', $username, $passwordHash);
            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) > 0) {
                mysqli_stmt_close($stmt);
                echo "<script>
                        alert('Akun berhasil didaftarkan');
                        document.location.href = 'login.php';
                      </script>";
            } else {
                $err = mysqli_error($koneksi);
                mysqli_stmt_close($stmt);
                echo "<script>alert('Gagal mendaftar: " . addslashes($err) . "');</script>";
            }
        }
    }
}

?>

</body>
</html>