<?php
use Core\Database;
//dd($_POST);
// TODO: use a unique db instance (implement singleton)
$config = require base_url("config.php");

$db = new Database($config);

// TODO: add validation logic

$db->query("delete from products WHERE id = :id", [
    ':id' => $_POST['id']
]);


header('location: /');
exit();