<?php
include('config.php');

$query = "SELECT * FROM Vehicles WHERE availability_status = 'Available'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>Car Rental System</h1>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="admin.php">Dashboard</a></li>
                <li><a href="logout.php">Logout (<?php echo $_SESSION['user_name']; ?>)</a></li>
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
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="car-card">
                <h3><?php echo htmlspecialchars($row['vehicle_name']); ?></h3>
                <p><strong>Model:</strong> <?php echo htmlspecialchars($row['model']); ?></p>
                <p><strong>Price/Day:</strong> $<?php echo htmlspecialchars($row['price_per_day']); ?></p>
                <p><strong>Status:</strong> <?php echo htmlspecialchars($row['availability_status']); ?></p>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="book.php?vehicle_id=<?php echo $row['vehicle_id']; ?>" class="btn">Book Now</a>
                <?php else: ?>
                    <a href="login.php" class="btn">Login to Book</a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>
</main>

<footer>
    <p>&copy; 2026 Car Rental System. All Rights Reserved.</p>
</footer>

</body>
</html>