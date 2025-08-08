<?php
include '../conn/db.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$booking_id = $_GET['id'] ?? '';
$cancelQuery = "UPDATE bookings SET payment='PAID' WHERE id='$booking_id'";

if ($conn->query($cancelQuery)) {
    header("Location: payment.php");
} else {
    echo "Error: " . $conn->error;
}
?>
