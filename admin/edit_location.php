<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
include '../conn/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt=$conn->prepare("SELECT * FROM location WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result =$stmt->get_result();
    $rows= $result->fetch_assoc();
    
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $driver = $_POST['driver'];
    $car=$_POST['car'];
    $pickup = $_POST['pickup'];
    $return = $_POST['return'];
    $price = $_POST['price'];
    $stmt=$conn->prepare("UPDATE location SET `driver` =?, `car` = ?, `pickup` =?, `return`=?, `price`=? WHERE id= ?");
    $stmt->bind_param("sssssi", $driver,$car, $pickup, $return, $price, $id);
   if($stmt->execute()){
    header("location:addlocation.php");
   }

    exit();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Car</title>
    <style>
body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color:rgb(243, 245, 247);
        }
.container {
    width: 40%;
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
p a{
 text-decoration:none;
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
        <h2>Edit Location</h2>
        <form method="POST">
            <label>Driver:</label>
            <input type="text" name="driver" value="<?php echo $rows['driver']; ?>" required>
            <label>Car:</label>
            <input type="text" name="car" value="<?php echo $rows['car']; ?>" required>

            <label>Pickup:</label>
            <input type="text" name="pickup" value="<?php echo $rows['pickup']; ?>" required>

            <label>Return:</label>
            <input type="text" name="return" value="<?php echo $rows['return']; ?>" required>

            <label>Price:</label>
            <input type="text" name="price" value="<?php echo $rows['price']; ?>" required>


            <button type="submit">Update</button>
            <p>back to<a href="addlocation.php">Add location</a></p>
        </form>
    </div>
</body>
</html>

