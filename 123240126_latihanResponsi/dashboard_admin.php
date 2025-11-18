<?php
session_start();
include 'connection.php';

$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin';

if ($role !== 'admin') {
    header('Location: dashboard_user.php');
    exit;
}

$query = "SELECT * FROM flights ORDER BY departure_date, departure_time";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard Admin - Airline Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Airline Booking System</a>
            <div class="d-flex align-items-center">
                <span class="navbar-text text-white me-3">
                    Selamat datang, <?php echo htmlspecialchars($username); ?>
                </span>
                <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>


    <div class="container my-4">
        <div class="mb-4">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard_admin.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="manage_flights.php">Kelola Penerbangan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="manage_users.php">Kelola Pengguna</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="booking_reports.php">Laporan Pemesanan</a>
                </li>
            </ul>
        </div>

        <!-- Daftar Tiket Pesawat -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-4 text-primary border-bottom border-primary pb-1">
                    Pesan Tiket Pesawat
                </h5>

                <div class="row g-3">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <div class="col-md-4">
                                <div class="card p-3 h-100">
                                    <h6><strong><?php echo htmlspecialchars($row['flight_code'] . ' - ' . $row['airline']); ?></strong>
                                    </h6>
                                    <p class="mb-1"><small>Rute:
                                            <?php echo htmlspecialchars($row['route_from'] . ' → ' . $row['route_to']); ?></small>
                                    </p>
                                    <p class="mb-1"><small><strong>Keberangkatan:</strong>
                                            <?php echo htmlspecialchars($row['departure_date'] . ' ' . $row['departure_time']); ?></small>
                                    </p>
                                    <p class="mb-1"><small><strong>Kedatangan:</strong>
                                            <?php echo htmlspecialchars($row['arrival_date'] . ' ' . $row['arrival_time']); ?></small>
                                    </p>
                                    <p class="mb-1"><small><strong>Kursi Tersedia:</strong>
                                            <?php echo htmlspecialchars($row['available_seats'] . '/' . $row['total_seats']); ?></small>
                                    </p>
                                    <p class="mb-3"><small><strong>Harga:</strong> Rp
                                            <?php echo number_format($row['price'], 0, ',', '.'); ?></small></p>
                                    <a href="edit_flight.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-warning btn-sm w-100 mb-2">Edit</a>
                                    <a href="delete_flight.php?id=<?php echo $row['id']; ?>"
                                        onclick="return confirm('Yakin ingin hapus data ini?')"
                                        class="btn btn-danger btn-sm w-100">Hapus</a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-center">Tidak ada data penerbangan tersedia.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>