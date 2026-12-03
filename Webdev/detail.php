<?php 
    include "includes/db.php";
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    $product = $stmt->fetch();
?>

<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="../styles.css?<?php echo time() ?>">

        <style>
            .button {
            border: none;
            border-radius: 4px;
            background-color: #adadad;
            color: black;
            padding: 10px 70px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 22px;
            margin: 40px 0px;
            cursor: pointer;
            transition-duration: 0.4s;
            }

            .button2 {
            border: none;
            border-radius: 4px;
            background-color: #adadad;
            color: black;
            padding: 10px 70px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 22px;
            margin: 40px 60px;
            cursor: pointer;
            transition-duration: 0.4s;
            }

            .button2:hover {box-shadow:0 8px 16px 0 rgba(0,0,0,0.6)}
            .button:hover {box-shadow:0 8px 16px 0 rgba(0,0,0,0.6)}
        </style>
    </head>
    <body> 
        <a href="../index.php">
            <div class="headeritem">
                <h1>Manga webshop</h1>
            </div>
        </a>
        <button type="button" class="cart" onclick="location.href='cart.php'">
	        <img src="./assets/cart.png" alt="Button Image" style="width: 80px; height: 60px; cursor: pointer;">
        </button>
        <div class="itemframe">
            <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['title']; ?>" style="height:700px;width:500px;">
        </div>
        <div class="itemtitle">
            <h1><?php echo $product['title']; ?></h1>
            <br>
            <br>
            <p>Prijs is inclusief btw</p>
            <h2>&euro; <?php echo $product['price']; ?></h2>
        </div>

        <button class="button" onclick="location.href='cart.php?id=<?php echo$product['id']; ?>'">Put in cart</button>

        <button class="button2" onclick="location.href='bestellen.php?id=<?php echo$product['id']; ?>'">Buy now</button>

        <div class="itemdesc">
            <p><?php echo $product['describtion']; ?></p>
        </div>

        <input type="hidden" name="product_id" value="<?php echo$product['id']; ?>">
    </body>
</html>