<?php 
include '../conn/db.php';

if(isset($_POST['signup'])){
    $name= htmlspecialchars($_POST['name']);
    $email=htmlspecialchars($_POST['email']);
    $phone = ($_POST['phone']);
    $password = password_hash(htmlspecialchars($_POST['password']), PASSWORD_BCRYPT);

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "invalid email input";
        exit;
    }
    $stmt = $conn->prepare("INSERT INTO admin (name, email, phone, password) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $password);
    if($stmt->execute()){
        echo 'sucessful';
    }else{
        echo 'failed';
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
    <title>Admin Signup</title>
</head>
<body>
    <div class="container">
        <div class="form">
            <h2>Admin Signup</h2>
            <form action="signup.php" method="post">
                <label>Name</label>
                <input type="text" name="name" required>
                <label>Email</label>
                <input type="email" name="email" required>
                <label>Phone Number</label>
                <input type="tel" name="phone" require>
                <label>Password</labl>
                <input type="password" name="password"required>
                <input type="submit" value="signup" name ="signup" class="button">
                <p>Already Have an account?<a href="login.php">login</a></p>
            </form>
        </div>
    </div>
</body>
</html>