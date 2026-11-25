<?php
//dd($_POST);
use Core\App;

$db = App::resolve('Core\Database');

$db->query("delete from products WHERE id = :id", [
    ':id' => $_POST['id']
]);


header('location: /');
exit();