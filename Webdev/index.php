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
        <link rel="stylesheet" href="./style.css">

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
            <p>Best manga's for a cheap price!</p>
            <button type="button" id="cart" onclick="check()">
	            <img src="./assets/cart.png"
     	        alt="Button Image" style="width: 80px; height: 60px; cursor: pointer;">
                
                <script>
                    let open = 0;
                    const cartbutton = document.querySelector('#cart');

                    function check() {
                        if (open == 1) {
                        console.log("yo")
                        open = 0;
                        element.style.marginRight = '700px';
                        document.getElementById("myForm").style.display = "block";
                        } else if (open == 0) {
                            open = 1;
                        document.getElementById("myForm").style.display = "none";
                        }
                    }

                    check();
                </script>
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
        <script src="https://raw.githubusercontent.com/janl/mustache.js/refs/heads/master/mustache.js"></script>
        
        <script>
            let renderer = null;
            function load() {
                renderer = {
                    to_html(template, products) {
                        return products.map(product => {
                            return template.replace(/\{\{(\w+)\}\}/g, (match, key) => {
                                return product[key] !== undefined ? product[key] : '';
                            });
                        }).join('');
                    }
                }
            };

            load();

            let clicked = 0;

            let product = '<?php echo ($products_json); ?>'
            let products = JSON.parse(product);
           
            
            function selectFunction(elem) {
                if(elem.value == "order") {
                } else if(elem.value == "low-high") {
                    products.sort((a, b) => a.price - b.price);
                } else if(elem.value == "high-low") {
                    products.sort((a, b) => b.price - a.price);
                }

                load();
                template = "<div class='product'> <a href={{page}}><img src={{image}} alt={{image}} style='width:300px;height:500px;'></a> <p> <h1>{{title}}</h1> <p> <h2>€{{price}}</h2></div>";
                let html = renderer.to_html(template, products);
                let productenLijst = document.getElementById("product-container");
                console.log(productenLijst)
                productenLijst.innerHTML = html;
            }
            
            let template = "<div class='product'> <a href={{page}}><img src={{image}} alt={{image}} style='width:300px;height:500px;'></a> <p> <h1>{{title}}</h1> <p> <h2>€{{price}}</h2></div>";

            let html = renderer.to_html(template, products);

            let productenLijst = document.getElementById("product-container");
            productenLijst.innerHTML = html;
            
        </script>
    </body>
</html>