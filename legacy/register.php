<?php
include "db.php";

if(isset($_POST['register'])){
    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql = "INSERT INTO users (fullname, email, password)
            VALUES ('$name','$email','$pass')";

    if($conn->query($sql)){
        echo "Registered successfully!<br>";
        echo "<a href='login.php'><button>Go to Login</button></a>";
    } else {
        echo "Error!";
    }
}
?>

<form method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button name="register">Register</button>
</form>