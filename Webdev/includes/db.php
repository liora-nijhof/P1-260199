<?php
$pdo = new PDO("mysql:host=mysql_db;dbname=manga_webshop;charset=utf8mb4", "root", "phpshit!!");
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);