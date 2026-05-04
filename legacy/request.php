<?php
include "db.php";

if(isset($_POST['submit'])){
    $name = $_POST['fullname'];
    $doc = $_POST['document'];

    $sql = "INSERT INTO requests (fullname, document, status)
            VALUES ('$name','$doc','Pending')";

    $conn->query($sql);
    echo "Request Sent!";
}
?>

<form method="POST">
    <input type="text" name="fullname" placeholder="Name"><br>
    <select name="document">
        <option>Cedula</option>
        <option>Clearance</option>
    </select><br>
    <button name="submit">Submit Request</button>
</form>