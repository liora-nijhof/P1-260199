<?php 
    include "includes/db.php";
    $sort = $_GET['sort-select'] ?? 'title';
    if ($sort == 'low-high') {
        $order = "price ASC";
    } elseif ($sort == 'high-low') {
        $order = "price DESC";
    } else {
        $order = "title";
    } 
    $stmt = $pdo->prepare("SELECT * FROM products ORDER BY $order");
    $stmt->execute();
    $products = $stmt->fetchAll();
    $products_json = json_encode($products);
?>

<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="styles.css?<?php echo time() ?>">
        
        <title>manga_webshop</title>
    </head>
    <body>
        <div class="header">
            <h1>Manga webshop</h1>
        </div>

        <button type="button" class="cart" onclick="location.href='cart.php'">
	        <img src="./assets/cart.png" alt="Button Image" style="width: 80px; height: 60px; cursor: pointer;">
        </button>
        
        <hr class="double">
        
        <div class="searchbar">
            <input type="text" placeholder="Search...">
        </div>
        <form action="" method="GET">
            <div class="selecter">
            <select name="sort-select" onchange="javascript:this.form.submit()">
                <option value="order">In order</option>
                <option value="low-high" <?php echo ($_GET['sort-select'] == 'low-high') ? "selected" : ''; ?>>Price low-high</option>
                <option value="high-low" <?php echo ($_GET['sort-select'] == 'high-low') ? "selected" : ''; ?>>Price high-low</option>
            </select>
            </div>
        </form>

        <div id="product-container"></div>

        <div class="products">
            <?php foreach ($products as $product) { ?>
                <div class="product">
                    <a href="detail.php?id=<?php echo $product['id']; ?>">
                    <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['title']; ?>" style="width:300px;height:500px;">
                    <h1><?php echo $product['title']; ?></h1> <p> 
                    <h2>&euro; <?php echo $product['price']; ?></h2></a>
                </div>
            <?php } ?>
        </div>

        <div class="footer">
            <div class="methoden">
                <h2>Payment methods</h2>
                <p>Hopes and dreams</p>
                <p>Gift-cards</p>
            </div>
            <div class="contact">
                <h2>Contact us</h2>
                <p>Email: dont@contact.me</p>
                <p>Phone-number: +31 676 76767</p>
            </div>
            <div class="about">
                <h2>About us</h2>
                <a href="https://eforms.com/images/2018/03/Employment-Job-Application.png"><p>J*b application</p></a>
            </div>
        </div>
    </body>
</html>