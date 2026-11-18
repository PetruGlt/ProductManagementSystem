<?php
const BASE_PATH = __DIR__ . '/../';
require BASE_PATH . "functions.php";
require base_url("Core/Router.php");

use Core\Router;


$router = new Router();


$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

$routes = require base_url("routes.php");

$router->route($method, $uri);

