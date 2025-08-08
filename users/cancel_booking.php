<?php
include '../conn/db.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$booking_id = $_GET['id'] ?? '';
$cancelQuery = "UPDATE bookings SET status='cancel' WHERE id='$booking_id' AND user_id='{$_SESSION['id']}'";

if ($conn->query($cancelQuery)) {
    header("Location: pending.php");
} else {
    echo "Error: " . $conn->error;
}
?>
