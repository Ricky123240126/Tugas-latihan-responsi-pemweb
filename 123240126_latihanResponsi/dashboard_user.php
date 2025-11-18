<?php
session_start();
include 'connection.php';

$query = "SELECT * FROM flights";
$result = mysqli_query($connection, $query);
if (!$result) {
    die("Query error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airline Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Airline Booking System</a>
            <div class="d-flex">
                <span class="navbar-text text-white me-3">
                    <p>Selamat datang, <?php echo $_SESSION['username']; ?></p>
                </span>
                <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <!-- Pesan Tiket Pesawat -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-4 text-primary border-bottom border-primary pb-1">Pesan Tiket Pesawat</h5>
                <div class="row g-3">
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $flight_code = $row['flight_code'];
                            $airline = $row['airline'];
                            $route_from = $row['route_from'];
                            $route_to = $row['route_to'];
                            $departure_date = $row['departure_date'];
                            $departure_time = $row['departure_time'];
                            $arrival_date = $row['arrival_date'];
                            $arrival_time = $row['arrival_time'];
                            $available_seats = $row['available_seats'];
                            $total_seats = $row['total_seats'];
                            $price = $row['price'];
                            ?>
                            <!-- Card Tiket -->
                            <div class="col-md-4">
                                <div class="card p-3">
                                    <h6><strong><?php echo htmlspecialchars($flight_code . ' - ' . $airline); ?></strong></h6>
                                    <p class="mb-1"><small>Rute:
                                            <span><?php echo htmlspecialchars($route_from . ' → ' . $route_to); ?></span></small>
                                    </p>
                                    <p class="mb-1"><small><strong>Keberangkatan:</strong>
                                            <?php echo htmlspecialchars($departure_date . ' ' . $departure_time); ?></small></p>
                                    <p class="mb-1"><small><strong>Kedatangan:</strong>
                                            <?php echo htmlspecialchars($arrival_date . ' ' . $arrival_time); ?></small></p>
                                    <p class="mb-1"><small><strong>Kursi Tersedia:</strong>
                                            <?php echo htmlspecialchars($available_seats . '/' . $total_seats); ?></small></p>
                                    <p class="mb-3"><small><strong>Harga:</strong> Rp
                                            <?php echo number_format($price, 0, ',', '.'); ?></small></p>
                                    <button class="btn btn-primary btn-sm w-100">Pesan Tiket</button>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<p class="text-center">Tidak ada tiket tersedia saat ini.</p>';
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3 text-primary border-bottom border-primary pb-1">Pemesanan Saya</h5>
                <p>Anda belum melakukan pemesanan apapun.</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>