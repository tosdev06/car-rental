<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

include '../conn/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pickup = $_POST['pickup'];
    $return= $_POST['return'];
    $price = $_POST['price'];
    $driver = $_POST['driver'];
    $car= $_POST['car'];

   $stmt = $conn->prepare("INSERT INTO location (`driver`,`car`, `pickup`, `return`, `price`) VALUES (?,?,?,?,?)");
   if(!$stmt){
    die("faied" .$conn->error);
   }
    $stmt->bind_param("sssss",$driver,$car, $pickup, $return, $price);
    if($stmt->execute()){
        header('location:addlocation.php');
    }else{
        echo 'failed'.$stmt->error;
    }
    $stmt->close();
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Location</title>
    <style>
body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color:rgb(243, 245, 247);
        }
.container {
    width: 27%;
    margin: 50px auto;
    background: white;
    padding: 20px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}

h2 {
    text-align: center;
    color: #333;
}

form {
    display: flex;
    flex-direction: column;
}

label {
    margin-top: 10px;
    font-weight: bold;
}

input, select {
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
}

button {
    margin-top: 20px;
    padding: 12px;
    background:rgb(52, 6, 218);
    color: white;
    border: none;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #218838;
}

@media screen and (max-width: 768px) {
    .container {
        width: 90%;
    }
}

    </style>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Add New Location</h2>
        <form method="POST">
           <label>Driver:</label>
            <input type="text" name="driver" required>
            <label>Car:</label>
            <input type="text" name="car" required>
            <label>Pickup:</label>
            <input type="text" name="pickup" value ="Akure" required>

            <label>Return:</label>
            <input type="text" name="return" required>

            <label>Price:</label>
            <input type="tel" name="price" required>


            <button type="submit">Add Location</button>
        </form>
    </div>
</body>
</html>
