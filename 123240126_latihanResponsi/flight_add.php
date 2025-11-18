<?php
session_start();
include 'connection.php';

if ($_SESSION['role'] != "admin") {
    header("location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Ambil data form
    $code = $_POST['flight_code'];
    $airline = $_POST['airline'];
    $from = $_POST['route_from'];
    $to = $_POST['route_to'];
    $d_date = $_POST['departure_date'];
    $d_time = $_POST['departure_time'];
    $a_date = $_POST['arrival_date'];
    $a_time = $_POST['arrival_time'];
    $total = $_POST['total_seats'];
    $price = $_POST['price'];

    // Saat buat baru, available_seats = total_seats
    $available = $total;

    $sql = "INSERT INTO flights (flight_code, airline, route_from, route_to, departure_date, departure_time, arrival_date, arrival_time, available_seats, total_seats, price) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $connection->prepare($sql);
    $stmt->bind_param("ssssssssiid", $code, $airline, $from, $to, $d_date, $d_time, $a_date, $a_time, $available, $total, $price);

    if ($stmt->execute()) {
        echo "<script>alert('Berhasil menambah data!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Error: " . $connection->error;
    }
}
?>

<!DOCTYPE html>

<body class="container mt-4">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <h3>Tambah Penerbangan</h3>
    <form method="POST">
        <div class="row mb-2">
            <div class="col"><label>Kode</label><input type="text" name="flight_code" class="form-control" required>
            </div>
            <div class="col"><label>Maskapai</label><input type="text" name="airline" class="form-control" required>
            </div>
        </div>
        <div class="row mb-2">
            <div class="col"><label>Dari (Kota Asal)</label><input type="text" name="route_from" class="form-control"
                    required></div>
            <div class="col"><label>Ke (Tujuan)</label><input type="text" name="route_to" class="form-control" required>
            </div>
        </div>
        <div class="row mb-2">
            <div class="col"><label>Tgl Berangkat</label><input type="date" name="departure_date" class="form-control"
                    required></div>
            <div class="col"><label>Jam Berangkat</label><input type="time" name="departure_time" class="form-control"
                    required></div>
        </div>
        <div class="row mb-2">
            <div class="col"><label>Tgl Tiba</label><input type="date" name="arrival_date" class="form-control"
                    required></div>
            <div class="col"><label>Jam Tiba</label><input type="time" name="arrival_time" class="form-control"
                    required></div>
        </div>
        <div class="row mb-2">
            <div class="col"><label>Total Kursi</label><input type="number" name="total_seats" class="form-control"
                    required></div>
            <div class="col"><label>Harga</label><input type="number" name="price" class="form-control" required></div>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="dashboard.php" class="btn btn-secondary">Batal</a>
    </form>
</body>