<?php
$conn = mysqli_connect("localhost","root","","mywebsite_db");
if(!$conn)
{
    die("Connection Failed:"  .mysqli_connect_errno());
}

?>