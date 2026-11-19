<?php

$router->get('/', "controllers/products/index.php");
$router->get('/home', "controllers/products/index.php");
$router->get('/products/create', "controllers/products/create.php");

$router->post('/product', "controllers/products/store.php");