<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['username'])) {
    header("location: menuLogin.php");
    exit();
}

$id = $_GET['id'];
$flight_query = mysqli_query($connection, "SELECT * FROM flight WHERE id = $id");
$flight = mysqli_fetch_assoc($flight_query);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nama_penumpang = $_POST['nama_penumpang'];
    $nomor_id = $_POST['nomor_id'];
    $username = $_SESSION['username'];

    // Ambil ID user
    $user_query = mysqli_query($connection, "SELECT id FROM user WHERE username='$username'");
    $user = mysqli_fetch_assoc($user_query);
    $user_id = $user['id'];

    // Simpan ke database pemesanan
    $stmt = $connection->prepare("INSERT INTO pemesanan (user_id, flight_id, nama_penumpang, nomor_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $user_id, $id, $nama_penumpang, $nomor_id);
    $stmt->execute();

    echo "<script>alert('Pemesanan Berhasil!'); window.location.href='dashboard_user.php';</script>";
}
?>

<!DOCTYPE html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-body">
            <h4 class="card-title border-bottom pb-2">Pesan Tiket Pesawat</h4>

            <div class="alert alert-light border">
                <strong><?= $flight['kode_penerbangan'] ?> - <?= $flight['maskapai'] ?></strong><br>
                Rute: <?= $flight['kota_asal'] ?> &rarr; <?= $flight['kota_tujuan'] ?><br>
                Harga: Rp <?= number_format($flight['harga']) ?>
            </div>

            <form method="POST">
                <div class="mb-3">
                    <label>Nama Penumpang</label>
                    <input type="text" name="nama_penumpang" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Nomor ID (KTP/Paspor)</label>
                    <input type="text" name="nomor_id" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Konfirmasi Pemesanan</button>
                <a href="dashboard_user.php" class="btn btn-link w-100 text-center text-decoration-none">Batalkan</a>
            </form>
        </div>
    </div>
</body>