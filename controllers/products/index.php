<?php

$entries = [];

use Core\App;
use Core\Validator;

$db = App::resolve('Core\Database');

$totalItems = $db->query("SELECT count(*) as total_products FROM products")->fetch();

$maxItemsPerPage = isset($_GET['limit']) && Validator::value((int)$_GET['limit'], 1, 50) ? (int)$_GET['limit'] : 10;

$maxPages = ceil($totalItems['total_products']/$maxItemsPerPage);
$pageNumber = isset($_GET['page']) && Validator::value((int)$_GET['page'], 1, $maxPages+1 ) ?  (int)$_GET['page'] : 1;
$offset = ($pageNumber - 1) * $maxItemsPerPage;

$data = $db->query("Select id, name, description, image_path, price, availability_date, stock_status  from products ORDER BY id LIMIT {$maxItemsPerPage} OFFSET {$offset} ")->fetchAll();

foreach ($data as $product) {
    $entries[] = $product;
}

//$mock_products = require base_url("test_data.php");
//
//foreach ($mock_products as $mock_product){
//    $entries[] = $mock_product;
//}

$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($isAjax) {
    header('Content-Type: application/json');
    echo json_encode([
        'entries' => $entries,
        'currentPage'    => $pageNumber,
        'totalPages'   => $maxPages,
        'totalItems'   => $totalItems['total_products'],
    ]);
    exit();
}

view("products/index.view.php", ['entries' => $entries] );
