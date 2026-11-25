<?php
//dd($_POST);
use Core\App;

$db = App::resolve('Core\Database');

if(isset($_POST['ids'])){
    $ids = explode(",", $_POST['ids']);
} else {
    $ids = [$_POST['id']];
}

foreach ($ids as $id) {
    $db->query("delete from products WHERE id = :id", [
        ':id' => $id
    ]);
}

if(isAjax()){
    json_response(['success' => true]);
}

header('location: /');
exit();