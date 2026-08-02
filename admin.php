<?php
include('config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Add vehicle logic
if (isset($_POST['add_vehicle'])) {
    $name = mysqli_real_escape_string($conn, $_POST['vehicle_name']);
    $model = mysqli_real_escape_string($conn, $_POST['model']);
    $price = $_POST['price_per_day'];

    mysqli_query($conn, "INSERT INTO Vehicles (vehicle_name, model, price_per_day, availability_status) VALUES ('$name', '$model', '$price', 'Available')");
    header("Location: admin.php");
}

// Fetch all bookings
$booking_query = "SELECT Bookings.booking_id, Users.name as user_name, Vehicles.vehicle_name, Bookings.booking_date, Bookings.return_date, Bookings.booking_status 
                 FROM Bookings 
                 JOIN Users ON Bookings.user_id = Users.user_id 
                 JOIN Vehicles ON Bookings.vehicle_id = Vehicles.vehicle_id";
$bookings = mysqli_query($conn, $booking_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Car Rental System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>Admin Panel</h1>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="container">
    <h2>Add New Vehicle</h2>
    <form action="admin.php" method="POST" style="margin: 20px 0;">
        <input type="text" name="vehicle_name" placeholder="Vehicle Name" required>
        <input type="text" name="model" placeholder="Model Year" required>
        <input type="number" step="0.01" name="price_per_day" placeholder="Price Per Day" required>
        <button type="submit" name="add_vehicle" class="btn">Add Vehicle</button>
    </form>

    <hr style="margin: 30px 0;">

    <h2>All Booking Requests</h2>
    <table border="1" cellpadding="10" cellspacing="0" style="width:100%; background:#fff; margin-top:15px;">
        <thead>
            <tr style="background:#eee;">
                <th>ID</th>
                <th>Customer</th>
                <th>Vehicle</th>
                <th>Booking Date</th>
                <th>Return Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($bookings)): ?>
                <tr>
                    <td><?php echo $row['booking_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['vehicle_name']); ?></td>
                    <td><?php echo $row['booking_date']; ?></td>
                    <td><?php echo $row['return_date']; ?></td>
                    <td><?php echo $row['booking_status']; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</main>
</body>
</html>