<?php
session_start();
include 'connection.php';

if ($_SESSION['role'] == "admin" && isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($connection, "DELETE FROM flights WHERE id = $id");
}
header("location: dashboard_admin.php");
?>