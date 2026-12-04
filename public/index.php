<?php
session_start();
const BASE_PATH = __DIR__ . '/../';
require BASE_PATH . "functions.php";
require base_url("Core/Router.php");
require base_url("Core/Database.php");
require base_url("Core/Validator.php");
require base_url("Core/Container.php");
require base_url("Core/App.php");

use Core\Database;
use Core\Router;

$config = require base_url("config.php");

//$db = new Database($config);
//
//$data = $db->query("Select * from products where id = 1", [":id" => $_GET["id"]])->fetch();

//dd($data);

require base_url("bootstrap.php");

$router = new Router();


$uri = parse_url($_SERVER['REQUEST_URI'])['path'];
$method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];

$routes = require base_url("routes.php");

$router->route($method, $uri);

