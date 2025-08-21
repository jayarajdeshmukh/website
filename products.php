<?php
 include("conn.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
</head>
<body>
    <h1>Our Products</h1>

    <div style="display:flex; flex-wrap:wrap; gap:20px;">
        <?php
      $result=mysqli_query($conn,"select *from products");
      while($row =mysqli_fetch_assoc($result))
      {
       ?>
       <div style="width:30%; border:1px solid #ccc; padding:10px; text-align: center; ">
            <h3><?=$row['id'] ?> </h3>
            <p><?= $row['name']  ?> </p>
            <p><?= $row['price']  ?> </p>
            <p><?= $row['description']  ?> </p>
       </div> 
     <?php } ?>
    
    </div>
</body>
</html>