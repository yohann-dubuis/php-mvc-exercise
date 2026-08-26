<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php require_once('partial/header.php'); ?>

<main>
    
    <h1><?php echo $firstProduct["title"]?></h1>
    <p>Prix : <?php echo $firstProduct["price"]; ?></p>
	<p>Prix promo : <?php echo $firstProduct["promotionPrice"]; ?></p>
	<img src=" <?php echo $firstProduct["image"]; ?>" alt="">
  
</main>
    
</body>
</html>

