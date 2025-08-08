<?php
session_start();
if (!isset($_SESSION['id'])) {
   header("Location: login.php");
    exit();
}
include '../conn/db.php';

$user_count = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$booking_count = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE status ='pending' ")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color:rgb(243, 245, 247);
        }
        .dashboard-container {
            width: 80%;
            margin: 20px auto;
            background: #fff;
            background:rgb(240, 118, 70);
            padding: 20px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        
        .dashboard-content {
            margin-top: 20px;
        }
        .summary-cards {
            display: flex;
            gap: 20px;
        }
        .card {
            flex: 1;
            background:rgb(1, 48, 26);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
    <?php include 'nav.php'; ?>
        <h2>Admin Dashboard</h2>
        <h2>Welcome, <span><?php echo $_SESSION['name']; ?></span></h2>
        <div class="dashboard-content">
            <div class="summary-cards">
               
                <div class="card">
                    <h3>Total Users</h3>
                    <p><?php echo $user_count; ?></p>
                </div>
                <div class="card">
                    <h3>Pending Bookings</h3>
                    <p><?php echo $booking_count; ?></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
