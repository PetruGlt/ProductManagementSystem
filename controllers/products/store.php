<?php

use Core\App;
use Core\Validator;

$db = App::resolve('Core\Database');

$errors = [];

if (!Validator::available_date($_POST['availability_date'])){
    $errors['availability_date'] = 'Not a valid date';
}
if (!Validator::value($_POST['price'], 0 , 99999)){
    $errors['price'] = 'Not a valid price';
}
if (!Validator::name($_POST['name'])){
    $errors['name'] = 'Not a valid name. Length must be between 3 and 100 characters';
}
if (!Validator::description($_POST['description'])){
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

    $img_name = basename($_FILES["image_path"]["name"]);
}

if (!empty($errors)) {
    if (isAjax()) {
        json_response(['errors' => $errors], 422);
    }
    view("products/create.view.php", [
        'errors' => $errors
    ]);
    return;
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
        'image_path' => $img_name ?? null,
        'availability_date' => $_POST['availability_date'],
        'stock_status' => isset($_POST['stock_status']) ? 1 : 0
    ]);

$_SESSION['success'] = 'Product created successfully';

if(isAjax()){
    json_response(['success' => true]);
}

header('location: /');
exit();