<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

include '../conn/db.php';
$user_id=$_SESSION['id'];
$sql = "SELECT bookings.*, users.name,users.phone FROM bookings JOIN location ON bookings.location_id = location.id JOIN users ON bookings.user_id =users.id WHERE user_id ='$user_id' AND status ='pending' ORDER BY created_at DESC";
$result = $conn->query($sql);
$id_counter = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental | Manage Bookings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color:rgb(243, 245, 247);
        }
        .container {
            width: 80%;
            margin: 20px auto;
            background: #fff;
            background:rgb(240, 118, 70);
            padding: 20px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
form {
    max-width: 500px;
    margin: auto;
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
}

input, select {
    width: 100%;
    margin-top: 5px;
}

table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
}

th, td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

th {
    background: #333;
    color: white;
}



.btn {
    background: #dc3545;
    padding: 5px 10px;
    text-decoration: none;
    color: white;
}

    </style>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
    <?php include 'nav.php'; ?>
        <h2>Pending Booking</h2>
        <table border ="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pickup</th>
                    <th>Return</th>
                    <th>car</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Time Booked</th>
                    <th>Action</th>
                   
                </tr>
            </thead>
            <?php if($result->num_rows >0){ ?>
            <tbody>
                
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $id_counter;?></td>
                    <td><?php echo $row['pickup']; ?></td>
                    <td><?php echo $row['return']; ?></td>
                    <td><?php echo $row['car']?></td>
                    <td>#<?php echo $row['price']; ?>.00</td>
                   
                    <td><?php echo ucfirst($row['status']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                <?php if ($row['status'] == 'pending') { ?>
                    <a href="cancel_booking.php?id=<?php echo $row['id']; ?>" class="btn"onclick="return confirm('Are you sure?');">Cancel</a>
                <?php } ?>
            </td>
                </tr>
                <?php $id_counter++; endwhile; exit;?>
               
            </tbody>
            <?php }else{ ?>
                    <div class="no-result"> No Pending Booking </div>
                <?php }?>
        </table>
        
    </div>
</body>
</html>
