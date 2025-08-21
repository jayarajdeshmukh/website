<?php
include("conn.php");
if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $name=$_POST['name'];
        $email=$_POST['email'];
        $phone=$_POST['phone'];
        $subject=$_POST['description'];
        mysqli_query($conn,"insert into contacts (name,email,phone,description) VALUES ('$name','$email','$phone','$description')");    
         echo "Thank you we'll contact you soon!";
    } 



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
</head>
<body>
    <h1>Contact Us</h1>
    <form method="POST">
        Name: <input type="text" name="name" required> <br><br>
        Email: <input type="email" name="email" required><br><br>
        Phone No: <input type="text" name="phone" required> <br><br>
        Description: <input type="text" name="	description	" required><br><br>
        <input type="submit" value="Submit">
 
    </form>
</body>
</html>