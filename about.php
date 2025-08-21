<?php
  include("conn.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
</head>
<body>
    <h1>About Us</h1>
    <?php
      $result = mysqli_query($conn,"select * from about");
      $row = mysqli_fetch_assoc($result);

    ?>

    <h3><?= $row['title'] ?> </h3>
    <p><?= $row['description']?> </p>
    


</body>
</html>