<?php
include('config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$vehicle_id = $_GET['vehicle_id'] ?? null;
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $vehicle_id = $_POST['vehicle_id'];
    $booking_date = $_POST['booking_date'];
    $return_date = $_POST['return_date'];

    $sql = "INSERT INTO Bookings (user_id, vehicle_id, booking_date, return_date, booking_status) 
            VALUES ('$user_id', '$vehicle_id', '$booking_date', '$return_date', 'Confirmed')";

    if (mysqli_query($conn, $sql)) {
        // Update vehicle status
        mysqli_query($conn, "UPDATE Vehicles SET availability_status = 'Rented' WHERE vehicle_id = '$vehicle_id'");
        $message = "Booking placed successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

$vehicle = null;
if ($vehicle_id) {
    $res = mysqli_query($conn, "SELECT * FROM Vehicles WHERE vehicle_id = '$vehicle_id'");
    $vehicle = mysqli_fetch_assoc($res);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Vehicle - Car Rental System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <form action="book.php" method="POST">
            <h2>Book Vehicle</h2>
            <?php if($message != '') echo "<p style='color:green;'>$message <a href='index.php'>Go Home</a></p>"; ?>
            
            <?php if($vehicle): ?>
                <p><strong>Car:</strong> <?php echo $vehicle['vehicle_name']; ?> (<?php echo $vehicle['model']; ?>)</p>
                <p><strong>Price/Day:</strong> $<?php echo $vehicle['price_per_day']; ?></p>
                
                <input type="hidden" name="vehicle_id" value="<?php echo $vehicle['vehicle_id']; ?>">
                
                <label>Booking Date:</label>
                <input type="date" name="booking_date" required>
                
                <label>Return Date:</label>
                <input type="date" name="return_date" required>
                
                <button type="submit" class="btn">Confirm Booking</button>
            <?php else: ?>
                <p>No vehicle selected. <a href="index.php">Choose a car</a>.</p>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>