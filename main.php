<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $bread= 60;
    $milk= 70;
    $total_bread= $bread * 2;
    $total_milk= $milk * 3;
    $amount = 500;

    $total_cost= $total_bread + $total_milk;
    $balance= $amount - $total_cost;
    echo "The balance due is\t " .$balance;
    echo "<br/>";
    echo "The total purchase cost is ".$total_cost;

    
    ?>
</body>
</html>