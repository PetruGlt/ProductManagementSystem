<?php
use Core\Database;

// TODO: use a unique db instance (implement singleton)
$config = require base_url("config.php");

$db = new Database($config);

// TODO: add validation logic

$product = $db->query("SELECT * FROM products where id = :id",
    [
        'id' => $_GET['id']
    ])->fetch();

view("products/show.view.php", ['product' => $product] );
