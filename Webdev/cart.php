<?php 
    $ids = $_COOKIE['products'] ?? '0,';
    if (isset($_GET['id'])) {
        setcookie('products', $ids . $_GET['id'] . ',');
        $_COOKIE['products'] = $ids . $_GET['id'] . ',';
    }
    $ids = $_COOKIE['products'] ?? '0,';
    include "includes/db.php";
    $ids = rtrim($ids, ',');
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($ids)");
    $stmt->execute();
    $products = $stmt->fetchAll();
?>

<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="styles.css?<?php echo time() ?>">

        <title>manga_cart</title>

        <style>
            .pay {
            border: none;
            border-radius: 4px;
            background-color: #adadad;
            color: black;
            padding: 10px 400px;
            text-align: center;
            text-decoration: none;
            display: flex;
            font-size: 40px;
            cursor: pointer;
            transition-duration: 0.4s;
            margin-top: 80px;
            margin-bottom: 80px;
            }

            .pay:hover {box-shadow:0 8px 16px 0 rgba(0,0,0,0.6)}
        </style>
    </head>
    <body>
        <a href="index.php" id="back">← Go back to shopping</a>

        <h1 id="carttitle">Shopping cart</h1>

        <?php foreach ($products as $product) { ?>
            <div class="cart-product">
                <a href="detail.php?id=<?php echo $product['id']; ?>">
                <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['title']; ?>" style="width:200px;height:300px;">
                <div class="text-cart">
                    <h1><?php echo $product['title']; ?></h1>
                    <h2><?php echo $product['describtion']; ?></h2>
                </div>
                <div class="price-cart">
                    <h2>&euro; <?php echo $product['price']; ?></h2></a>
                </div>
                <div class="remove">
                    <h2>Remove from cart</h2>
                </div>
            </div>
        <?php } ?>

        <div class="container">
            <button onclick="location.href='bestellen.php'" class="pay">Pay</button>
        </div>
    </body>
</html>
