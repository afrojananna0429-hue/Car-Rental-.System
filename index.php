<?php
// Start session to manage user authentication
session_start();

// Include database connection configuration
include('config.php');

// Fetch all cars where status is 'available'
$query = "SELECT * FROM cars WHERE status = 'available'";
$result = mysqli_query($conn, $query);

// Handle database connection or query errors
if (!$result) {
    die("Database Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Car Rental System</h1>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="admin.php">Dashboard</a></li>
                <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['user_name'] ?? 'User'); ?>)</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main class="container">
    <h2>Available Cars</h2>
    
    <div class="car-grid">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="car-card">
                    <!-- Display Image if available, or a fallback placeholder -->
                    <?php if (!empty($row['image'])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['brand'] . ' ' . $row['model']); ?>" class="car-image">
                    <?php endif; ?>

                    <h3><?php echo htmlspecialchars($row['brand'] . ' ' . $row['model']); ?></h3>
                    <p><strong>Plate Number:</strong> <?php echo htmlspecialchars($row['plate_number']); ?></p>
                    <p><strong>Price/Day:</strong> $<?php echo number_format($row['price_per_day'], 2); ?></p>
                    <p><strong>Status:</strong> <span class="badge available"><?php echo ucfirst(htmlspecialchars($row['status'])); ?></span></p>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="book.php?car_id=<?php echo urlencode($row['id']); ?>" class="btn">Book Now</a>
                    <?php else: ?>
                        <a href="login.php" class="btn">Login to Book</a>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No available cars found at the moment.</p>
        <?php endif; ?>
    </div>
</main>

<footer>
    <p>&copy; 2026 Car Rental System. All Rights Reserved.</p>
</footer>

</body>
</html>