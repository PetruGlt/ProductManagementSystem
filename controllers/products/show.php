<?php
use Core\App;

$db = App::resolve('Core\Database');

$product = $db->query("SELECT * FROM products where id = :id",
    [
        'id' => $_GET['id']
    ])->fetch();

view("products/show.view.php", ['product' => $product] );
