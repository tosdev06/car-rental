<?php
include '../conn/db.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if(isset($_POST['date'])){
    $user_id = $_SESSION['id'];
    $time= $_POST['time'];
    $conn->query("UPDATE bookings SET time_booked TO '$time' WHERE user_id = '$user_id'");
}


if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $user_id = $_SESSION['id'];
    $location = $_GET['id'] ?? '';
    $result=$conn->query("SELECT *FROM location WHERE id = '$location'");
    $rows=$result->fetch_assoc();
    $driver=$rows['driver'];
    $car =$rows['car'];
    $pickup=$rows['pickup'];
    $return=$rows['return'];
    $price=$rows['price'];
    
    $pen=$conn->query("SELECT *FROM bookings WHERE user_id='$user_id' AND status='pending'");
    if($pen->num_rows >0){
      echo "
      <script>
            alert('you can not have more than one pending');
            document.location.href='location.php';
      </script>
      
           ";
           exit;
    }
    
   
    $insert = "INSERT INTO bookings (`user_id`, `location_id`, `driver`,`car`,`pickup`, `return`, `price`,`time_booked`)
                            VALUES ('$user_id', '$location', '$driver','$car', '$pickup', '$return', '$price','$time')";
    if ($conn->query($insert)) {
        header("Location: pending.php");
    } else {
        echo "Error: " . $conn->error;
    }

}
?>
                       