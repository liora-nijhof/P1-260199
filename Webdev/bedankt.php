<?php 
    $voornaam = htmlspecialchars($_POST['voornaam'] ?? '');
    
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

    if (isset($_SERVER['HTTP_COOKIE'])) {
    $cookies = explode(';', $_SERVER['HTTP_COOKIE']);
    foreach($cookies as $cookie) {
        $parts = explode('=', $cookie);
        $name = trim($parts[0]);
        setcookie($name, '', time()-1000);
        setcookie($name, '', time()-1000, '/');
    }
}
?>

<h2>Bedankt, <?php echo $voornaam; ?>!</h2>
<p>Je bestelling van <?php foreach ($products as $product) { echo $product['title']; } ?> is ontvangen.</p>