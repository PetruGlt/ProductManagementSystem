<?php

$router->get('/', "controllers/products/index.php");
$router->get('/home', "controllers/products/index.php");
$router->get('/products/create', "controllers/products/create.php");
$router->get('/products/edit', "controllers/products/edit.php");


$router->get('/product', "controllers/products/show.php");
$router->post('/product', "controllers/products/store.php");
$router->put('/product', "controllers/products/update.php");
$router->delete('/product', "controllers/products/delete.php");