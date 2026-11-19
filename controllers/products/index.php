<?php

$entries = [];
use Core\Database;

$config = require base_url("config.php");

$db = new Database($config);

$data = $db->query("Select * from products")->fetchAll();

foreach ($data as $product) {
    $entries[] = $product;
}

//$mock_products = require base_url("test_data.php");
//
//foreach ($mock_products as $mock_product){
//    $entries[] = $mock_product;
//}

view("products/index.view.php", ['entries' => $entries] );