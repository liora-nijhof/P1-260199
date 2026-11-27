<?php 
    include "includes/db.php";
    $products = $pdo->query("SELECT * FROM products")->fetchAll();

    $products_json = json_encode($products);
?>

<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="styless.css">

        <script src="shop.js"></script>
        
        <title>manga_webshop</title>

        <style>
            .rectangle {
                margin-top: -450px;
                height: 13650px;
                width: 850px;
                background-color: #ffffff;
                top: 0;
                position: sticky;
            }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>Manga webshop</h1>
            <button type="button" id="cart">
	            <img src="./assets/cart.png"
     	        alt="Button Image" style="width: 80px; height: 60px; cursor: pointer;">
            </button>

            <div class="form-popup">
                <div class="rectangle" style="display:none;" id="myForm"></div>
            </div>
        </div>
        <hr class="double">
        <div class="searchbar">
            <input type="text" placeholder="Search...">
        </div>
        <div class="sort-select">
            <select id="sort-select" onchange="selectFunction(this)">
                <button>
                    <selectedcontent></selectedcontent>
                </button>

                <option value="order">In order</option>
                <option value="low-high">Price low-high</option>
                <option value="high-low">Price high-low</option>
            </select>
        </div>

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