<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

include '../conn/db.php';

if(isset($_POST['search'])){
    $id_counter =1;
    $search= htmlspecialchars($_POST['sea']);
    $stmt=$conn->prepare("SELECT *FROM location WHERE `return` LIKE ? OR `car` LIKE ? " );
    if(!$stmt){
        die("failed".$conn->error);
    }
    $stmt->bind_param("ss", $search,$search);
    $stmt->execute();
    $result= $stmt->get_result();
    if($result->num_rows > 0){?>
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

.btn{
    background:rgb(2, 80, 28);
    padding: 5px 10px;
    text-decoration: none;
    color: #fff;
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
input {
    width:60%;
    padding: 10px;
    margin: 10px 0;
    outline:none;
    border: 1px solid #ddd;
    border-radius: 10px 0px 0px 10px;
}
.form{
    display:flex;
    justify-content:center;
}
.button {
    width: 25%;
    padding: 10px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 0px 10px 10px 0px;
    cursor: pointer;
}

.button:hover {
    background: #0056b3;
}
    </style>
       <div class="container">
       <?php include 'nav.php'; ?>
       <h2>Search</h2>
       <div class="form">
        <form action="search.php" method="post">
            <input type="text" name="sea" placeholder="Search City Or Cars" required>
            <input type="submit" value="search" name ="search"class="button" >
        </form>
        </div>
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
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $id_counter;?></td>
                <td><?php echo $row['driver']; ?></td>
                <td><?php echo $row['car'];?></td>
                <td><?php echo $row['pickup']; ?></td>
                <td><?php echo $row['return']; ?></td>
                <td>#<?php echo $row['price']; ?>.00</td>
                <td>
                    <a href="book.php?id=<?php echo $row['id']; ?>" class="btn"onclick="return confirm('Are you sure?');">Book</a>
                
                </td>
            </tr>
            <?php $id_counter++; endwhile; ?>
        </tbody>
    </table>
       </div>
    
         <?php
        }else{?>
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

.btn{
    background:rgb(2, 80, 28);
    padding: 5px 10px;
    text-decoration: none;
    color: #fff;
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
input {
    width:60%;
    padding: 10px;
    margin: 10px 0;
    outline:none;
    border: 1px solid #ddd;
    border-radius: 10px 0px 0px 10px;
}
.form{
    display:flex;
    justify-content:center;
}
.button {
    width: 25%;
    padding: 10px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 0px 10px 10px 0px;
    cursor: pointer;
}

.button:hover {
    background: #0056b3;
}
    </style>
            <div class="container">
       <?php include 'nav.php'; ?>
       <h2>Search</h2>
       <div class="form">
        <form action="search.php" method="post">
            <input type="text" name="sea" placeholder="Search City Or Cars" required>
            <input type="submit" value="search" name ="search"class="button" >
        </form>
        </div>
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
            <p> No Search <?php $search ?></p>
            <?php $id_counter++;?>
        </tbody>
    </table>
       </div>

    <?php    }

 $stmt->close();
 
 exit;
}
?>