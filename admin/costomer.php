<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

include '../conn/db.php';

$sql = "SELECT * FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);
$id_counter =1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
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
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}

th {
    background: #333;
    color: white;
}

.btn-delete {
    background: #dc3545;
    padding: 5px 10px;
    text-decoration: none;
    color: white;
    border-radius: 3px;
}

    </style>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
    <?php include 'nav.php'; ?>
        <h2>Manage Users</h2>
       
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Registered At</th>
                   
                </tr>
            </thead>
            <tbody>
                <?php
                if($result->num_rows >0){?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $id_counter;?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        
                    </tr>
                <?php $id_counter++; endwhile; ?>
              <?php  }else {?>
                <p>No Users</p>
            <?php  }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
