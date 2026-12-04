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

    <title>bestellen</title>
</head>
<body>
    <div class="order-title">
        <h1>Place order for:</h1>
        <h2><?php foreach ($products as $product) { echo $product['title']; } ?></h2>
    </div>

    <div class="veld">
        <label for="voornaam">Voornaam = </label>
        <input type="text" id="voornaam" name="voornaam" required>
    </div>

    <div class="veld">
        <label for="achternaam">Achternaam = </label>
        <input type="text" id="achternaam" name="achternaam" required>
    </div>

    <div class="veld">
        <label for="email">E-mailadres = </label>
        <input type="email" id="email" name="email" required>
    </div>

    <div class="veld">
        <input type="checkbox" id="voorwaarden" name="voorwaarden" required>
        <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>
    </div>

    <div class="veld">
        <div id="total">Total: &euro; <?php foreach ($products as $product) { echo $product['price']; } ?></div>
    </div>

    <div class="container">
        <input type="submit" value="Bestelling plaatsen" class="knop" onclick="location.href='bedankt.php'">
    </div>
</body>
</html>