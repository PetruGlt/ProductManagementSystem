<?php
use Core\Database;
//dd($_POST);
// TODO: use a unique db instance (implement singleton)
$config = require base_url("config.php");

$db = new Database($config);

// TODO: add validation logic

$db->query("UPDATE products set 
                    name = :name, 
                    description = :description,
                    price = :price, 
                    image_path = :image_path,
                    availability_date= :availability_date,
                    stock_status = :stock_status
                    WHERE id = :id", [
                        ':name' => $_POST['name'],
                        ':description' => $_POST['description'],
                        ':price' => $_POST['price'],
                        ':image_path' => $_POST['image_path'],
                        ':availability_date' => $_POST['availability_date'],
                        ':stock_status' => $_POST['stock_status'] ? 1 : 0,
                        ':id' => $_POST['id']
                    ]);


header('location: /product?id=' . $_POST['id']);
exit();