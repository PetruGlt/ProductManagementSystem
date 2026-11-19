<?php
use Core\Database;

// TODO: use a unique db instance (implement singleton)
$config = require base_url("config.php");

$db = new Database($config);

// TODO: add validation logic

$db->query("INSERT INTO products(name, description, price, image_path, availability_date, stock_status) VALUES(:name, :description, :price, :image_path, :availability_date, :stock_status)",
    [
        'name' => $_POST['name'],
        'description' => $_POST['description'],
        'price' => $_POST['price'],
        'image_path' => $_POST['image_path'],
        'availability_date' => $_POST['availability_date'],
        'stock_status' => $_POST['stock_status'] ? 1 : 0
    ]);

header('location: /');
exit();