<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electro Piscine</title>


    <link rel="stylesheet" href="../assets/style.css">


</head>
<body>
    <header class="header">
        
    </header>

    <main>
        <section>
    <?php foreach($products as $product) {
        
        if ($product["isPublished"]); {?>
        
        <article>
        
            <h2><?php echo $product["title"]; ?> </h2>
            <p><?php echo $product ["price"];?> </p>
            <p><?php echo $product ["promotionPrice"];?> </p>
            <img src="<?php echo $product ["image"];?>">
            <p><?php echo $product ["category"];?> </p>
       
        </article>
   <?php } ?>
 <?php } ?>
        </section>



    </main>
    













</body>
</html>