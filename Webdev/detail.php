<?php 
    include "includes/db.php";
    $products = $pdo->query("SELECT * FROM products WHERE id = $_GET['id']")->fetchAll();

    $products_json = json_encode($products);
?>

<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="../style.css">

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
        <a href="../index.php" style="text-decoration: none;">
            <div class="headeritem">
                <h1>Manga webshop</h1>
            </div>
        </a>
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

        <button class="button">Put in cart</button>

        <button class="button2">Buy now</button>

        <div class="itemdesc">
            <p>In an alchemical ritual gone wrong, Edward Elric lost his arm and his leg, and his brother Alphonse became nothing but a soul in a suit of armor. Equipped with mechanical "auto-mail" limbs, Edward becomes a state alchemist, seeking the one thing that can restore his and his brother's bodies...the legendary Philosopher's Stone.</p>
        </div>
    </body>
</html>