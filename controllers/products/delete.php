<?php
//dd($_POST);
use Core\App;

$db = App::resolve('Core\Database');

if(isset($_POST['ids'])){
    $ids = explode(",", $_POST['ids']);
} else {
    $ids = [$_POST['id']];
}

$placeholders = implode(',', array_fill(0, count($ids), '?'));

$db->query("delete from products WHERE id IN ($placeholders)", $ids);

// If the bulk delete operation is performed, the notification will be displayed by the js on the index page
if (!isset($_POST['ids'])) {
    $_SESSION['success'] = 'Product deleted successfully';
}

if(isAjax()){
    json_response(['success' => true]);
}

header('location: /');
exit();