<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

include '../conn/db.php';

if (isset($_GET['id'])) {
    $booking_id = $_GET['id'];

    $sql = "UPDATE bookings SET status='approved' WHERE id=$booking_id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: bookings.php");
    } else {
        echo "Error updating record: " . $conn->error;
    }
} else {
    header("Location: bookings.php");
}
?>
