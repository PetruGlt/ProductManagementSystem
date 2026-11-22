<?php
use Core\Database;
use Core\Validator;

// TODO: use a unique db instance (implement singleton)
$config = require base_url("config.php");

$db = new Database($config);

// TODO: add validation logic

$errors = [];

if (!Validator::available_date($_POST['availability_date'])){
    $errors['availability_date'] = 'Not a valid date';
}
if (!Validator::value($_POST['price'], 0 , 999999)){
    $errors['price'] = 'Not a valid price';
}
if (!Validator::name($_POST['name'])){
    $errors['name'] = 'Not a valid name. Length must be between 3 and 100 characters';
}
if (!Validator::description($_POST['name'])){
    $errors['description'] = 'Invalid description. Length must be between 20 and 1.000 characters';
}

// upload file
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["image_path"]["name"]);

if($_FILES["image_path"]["size"] > 0) {
    $uploadError = Validator::uploaded_file($target_file);

    if ($uploadError !== false) {
        $errors['image_path'] = $uploadError;
    } elseif (!move_uploaded_file($_FILES["image_path"]["tmp_name"], $target_file)) {
        $errors['image_path'] = 'Failed uploading file';
    }

    if (!empty($errors)) {
        view("products/create.view.php", [
            'errors' => $errors
        ]);
        return;
    }

    $img_name = basename($_FILES["image_path"]["name"]);
}

$db->query("INSERT INTO products(
                     name,
                     description,
                     price,
                     image_path,
                     availability_date,
                     stock_status) VALUES(:name, :description, :price, :image_path, :availability_date, :stock_status)",
    [
        'name' => $_POST['name'],
        'description' => $_POST['description'],
        'price' => $_POST['price'],
        'image_path' => $img_name ?? $_POST['image_path'],
        'availability_date' => $_POST['availability_date'],
        'stock_status' => $_POST['stock_status'] ? 1 : 0
    ]);


header('location: /');
exit();