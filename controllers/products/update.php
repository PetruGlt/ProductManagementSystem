<?php
use Core\Database;
use Core\Validator;

//dd($_POST);
// TODO: use a unique db instance (implement singleton)
$config = require base_url("config.php");

$db = new Database($config);

$product = $db->query("SELECT * FROM products WHERE id = :id", [
    'id' => $_POST['id']
])->fetch();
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
if (!Validator::description($_POST['description'])){
    $errors['description'] = 'Invalid description. Length must be between 20 and 1.000 characters';
}


if ($_FILES["image_path"]["size"] > 0) {
    // upload file
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["image_path"]["name"]);

    // Unique photo for each product
//    $uploadError = Validator::uploaded_file($target_file,$acceptedTypes = ['png', 'jpeg', 'jpg'], $unique = true);

    // The same photo can be used by multiple products (default)
    $uploadError = Validator::uploaded_file($target_file);

    if ($uploadError !== false) {
        $errors['image_path'] = $uploadError;
    } elseif (!move_uploaded_file($_FILES["image_path"]["tmp_name"], $target_file)) {
        $errors['image_path'] = 'Failed uploading file';
    }

    if (! empty($errors)){

        view("products/edit.view.php", [
            'product' => $product,
            'errors' => $errors
        ]);
        return;
    }

    $img_name = basename($_FILES["image_path"]["name"]);
}
;
// until here
$file_path= $db->query("select image_path from products where id = :id", [
    ':id' => $_POST['id']
])->fetch() ?? '';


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
                        ':image_path' => $img_name ?? $file_path['image_path'],
                        ':availability_date' => $_POST['availability_date'],
                        ':stock_status' => $_POST['stock_status'] ? 1 : 0,
                        ':id' => $_POST['id']
                    ]);


header('location: /product?id=' . $_POST['id']);
exit();