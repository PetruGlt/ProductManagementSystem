<?php

$entries = [];
use Core\Database;
use Core\Validator;

$config = require base_url("config.php");

$db = new Database($config);

$totalItems = $db->query("SELECT count(*) as total_products FROM products")->fetch();

$maxItemsPerPage = isset($_GET['limit']) && Validator::value((int)$_GET['limit'], 1, 50) ? (int)$_GET['limit'] : 10;

$maxPages = ceil($totalItems['total_products']/$maxItemsPerPage);
$pageNumber = isset($_GET['page']) && Validator::value((int)$_GET['page'], 1, $maxPages+1 ) ?  (int)$_GET['page'] : 1;
$offset = ($pageNumber - 1) * $maxItemsPerPage;

$data = $db->query("Select * from products LIMIT {$maxItemsPerPage} OFFSET {$offset}")->fetchAll();

foreach ($data as $product) {
    $entries[] = $product;
}

//$mock_products = require base_url("test_data.php");
//
//foreach ($mock_products as $mock_product){
//    $entries[] = $mock_product;
//}

view("products/index.view.php", ['entries' => $entries] );