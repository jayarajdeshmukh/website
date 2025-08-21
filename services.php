<?php
  include("conn.php")
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services</title>
</head>
<body>
    <h1>Our Services</h1>

    <div style="display:flex; flex-wrap:wrap; gap:20px;">
        <?php
      
      $result=mysqli_query($conn,"SELECT * FROM services");
      while ($row=mysqli_fetch_array($result)) 
      
      {
       ?>
       <div style="width:30%; border:1px solid #ccc; padding:10px; ">
            <h3><?=$row['title'] ?> </h3>
            <p><?= $row['description']  ?> </p>
       </div> 
     <?php } ?>
    
    </div>
</body>
</html>