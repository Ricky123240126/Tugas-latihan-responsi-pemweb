<?php
include_once(__DIR__ . '/connection.php');

$nama = $_POST['nama'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$cekpassword = $_POST['cekpassword'];
$role = 'user';

if ($password !== $cekpassword) {
    echo "<script>alert('Password dan cek password tidak sama!'); window.location.href='menuRegister.php';</script>";
    exit();
}
if ($username == 'admin') {
    $role = 'admin';
}

$sql = "INSERT INTO user(nama, username, email, password, role) VALUES (?,?,?,?,?)";
$stmt = $connection->prepare($sql);
$stmt->bind_param("sssss", $nama, $username, $email, $password, $role);

try {
    if ($stmt->execute()) {
        echo "<script>alert('Register berhasil'); window.location.href='menuLogin.php';</script>";
        exit();
    }
} catch(mysqli_sql_exception $e) {
    echo "error mysql: " . $e->getMessage();
}
?>
