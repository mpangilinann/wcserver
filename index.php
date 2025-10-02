<?php 
    $info = [
        'Brand' => 'Honda',
        'Year' => 2024,
        'Model' => 'Civic',
    ];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href ="css/styles.css"/>
    <title>Mikko Shop</title>
</head>
<body>
    <img src="img/backdrop.png"/>
    <div id="main-container">
        <h1>Most Selling Car</h1>
        <p>Brand: <?php echo $info['Brand']?></p>
        <p>Year: <?php echo $info['Year']?></p>
        <p>Model: <?php echo $info['Model']?></p>
    </div>
</body>
</html>