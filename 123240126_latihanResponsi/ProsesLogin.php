<?php
session_start();
include 'connection.php';

if (isset($_SESSION['username'])) {
    header("location: dashboard.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user WHERE username = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $row = mysqli_fetch_assoc($result);
        if ($password === $row['password']) {
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $row['role'];
            if ($row['role'] === 'admin') {
                header('location: dashboard_admin.php');
                exit();
            }else if ($row['role'] === 'user') {
                header('location: dashboard_user.php');
                exit();
            }
        } else {
            echo "<script>alert('password salah!'); window.location.href='menuLogin.php';</script>";
        }
    } else {
        echo "<script>alert('username tidak ditemukan!'); window.location.href='menuLogin.php';</script>";
    }
}
?>