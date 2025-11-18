<?php
session_start();
include 'connection.php';

if ($_SESSION['role'] != "admin") {
    header("location: dashboard.php");
    exit();
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($connection, "SELECT * FROM flights WHERE id=$id"));

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $code = $_POST['flight_code'];
    $airline = $_POST['airline'];
    $from = $_POST['route_from'];
    $to = $_POST['route_to'];
    $d_date = $_POST['departure_date'];
    $d_time = $_POST['departure_time'];
    $a_date = $_POST['arrival_date'];
    $a_time = $_POST['arrival_time'];
    $total = $_POST['total_seats']; // Update total
    $price = $_POST['price'];

    // Note: available_seats tidak diupdate paksa agar tidak merusak data booking yg sudah masuk, 
    // kecuali Anda ingin meresetnya. Disini kita hanya update info dasar.

    $sql = "UPDATE flights SET flight_code=?, airline=?, route_from=?, route_to=?, departure_date=?, departure_time=?, arrival_date=?, arrival_time=?, total_seats=?, price=? WHERE id=?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("ssssssssidi", $code, $airline, $from, $to, $d_date, $d_time, $a_date, $a_time, $total, $price, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Berhasil update data!'); window.location.href='dashboard.php';</script>";
    }
}
?>
<!DOCTYPE html>

<body class="container mt-4">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <h3>Edit Penerbangan</h3>
    <form method="POST">
        <div class="mb-2"><label>Kode</label><input type="text" name="flight_code" value="<?= $data['flight_code'] ?>"
                class="form-control" required></div>

        <div class="mb-2"><label>Maskapai</label><input type="text" name="airline" value="<?= $data['airline'] ?>"
                class="form-control" required></div>

        <div class="row mb-2">
            <div class="col"><label>Dari</label><input type="text" name="route_from" value="<?= $data['route_from'] ?>"
                    class="form-control" required></div>
            <div class="col"><label>Ke</label><input type="text" name="route_to" value="<?= $data['route_to'] ?>"
                    class="form-control" required></div>
        </div>

        <div class="row mb-2">
            <div class="col"><label>Tgl Berangkat</label><input type="date" name="departure_date"
                    value="<?= $data['departure_date'] ?>" class="form-control" required></div>
            <div class="col"><label>Jam Berangkat</label><input type="time" name="departure_time"
                    value="<?= $data['departure_time'] ?>" class="form-control" required></div>
        </div>
        <div class="row mb-2">
            <div class="col"><label>Tgl Tiba</label><input type="date" name="arrival_date"
                    value="<?= $data['arrival_date'] ?>" class="form-control" required></div>
            <div class="col"><label>Jam Tiba</label><input type="time" name="arrival_time"
                    value="<?= $data['arrival_time'] ?>" class="form-control" required></div>
        </div>

        <div class="row mb-2">
            <div class="col"><label>Total Kursi</label><input type="number" name="total_seats"
                    value="<?= $data['total_seats'] ?>" class="form-control" required></div>
            <div class="col"><label>Harga</label><input type="number" name="price" value="<?= $data['price'] ?>"
                    class="form-control" required></div>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="dashboard.php" class="btn btn-secondary">Batal</a>
    </form>
</body>