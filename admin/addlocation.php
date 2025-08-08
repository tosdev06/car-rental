<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

include '../conn/db.php';

$sql = "SELECT * FROM location";
$result = $conn->query($sql);
$id_counter =1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Location</title>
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
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

th {
    background: #333;
    color: white;
}

td img {
    border-radius: 5px;
}

.btn-add {
    display: inline-block;
    padding: 10px 15px;
    background:rgb(7, 2, 85);
    color: white;
    text-decoration: none;
    border-radius: 5px;
    margin-bottom: 10px;
}

.btn-edit {
    background:rgb(2, 80, 28);
    padding: 5px 10px;
    text-decoration: none;
    color: #fff;
    border-radius: 5px;
}

.btn-delete {
    background: #dc3545;
    padding: 5px 10px;
    text-decoration: none;
    color: white;
    border-radius: 5px;
}

p a{
    cursor:pointer;
    text-decoration:none;
    font-size:25px;
    color:#333;
}
.hed{
    display: flex;
   justify-content: space-between;
}
    </style>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
    <?php include 'nav.php'; ?>
        <h2>Manage Location</h2>
       
        <a href="add_location.php" class="btn-add">+ Add New Location</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Driver</th>
                    <th>Car</th>
                    <th>Pick up</th>
                    <th>Return</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if($result->num_rows >0){  ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $id_counter;?></td>
                    <td><?php echo $row['driver']; ?></td>
                    <td><?php echo $row['car'];?></th>
                    <td><?php echo $row['pickup']; ?></td>
                    <td><?php echo $row['return']; ?></td>
                    <td>#<?php echo $row['price']; ?>.00</td>
                    <td>
                        <a href="edit_location.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                        <a href="delete_location.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?');">Delete</a>
                    </td>
                </tr>
                <?php $id_counter++; endwhile; ?>
            
            <?php } else{?>
           <p>NO Available Location</p>
          <?php  }?>
                
            </tbody>
        </table>
    </div>
</body>
</html>
