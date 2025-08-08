<?php 
session_start();
include '../conn/db.php';

if(isset($_POST['login'])){
    $email=htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "invalid email input";
        exit;
    }
    $stmt = $conn->prepare("SELECT *FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email,);
    $stmt->execute();
    $result =$stmt->get_result();

    if($result->num_rows > 0){
        $row =$result->fetch_assoc();

        if(password_verify($password, $row['password'])){
            $_SESSION['id']= $row['id'];
            header("location: dashboard.php");
        }
        else{
            echo "invalid email or password";
        }
    }else{
        echo "invalid email or password";
    }
   
    $stmt->close();
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
     .container {
    width: 350px;
    margin: 50px auto;
    background: white;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    text-align: center;
}

input {
    width: 90%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ddd;
    border-radius: 3px;
}

.button {
    width: 100%;
    padding: 10px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 3px;
    cursor: pointer;
}

.button:hover {
    background: #0056b3;
}

.error {
    color: red;
    margin-top: 10px;
}
    </style>
    <title>Admin Login</title>
</head>
<body>
    <div class="container">
        <div class="form">
            <h2>Admin Signup</h2>
            <form action="login.php" method="post">
                <label>Email</label>
                <input type="email" name="email" required>
                <label>Password</labl>
                <input type="password" name="password"required>
                <input type="submit" value="login" name ="login" class="button">
                <p>Don't Have an account?<a href="signup.php">Signup</a></p>
            </form>
        </div>
    </div>
</body>
</html>