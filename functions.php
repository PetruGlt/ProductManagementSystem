<?php

function dd($value){
    echo "<pre>";
    var_dump($value);
    echo "</pre>";
    die();
}

function base_url($path){
    return BASE_PATH . $path;
}

function view($path, $data =[]){
    extract($data);
    require base_url('views/') . $path;
}

function style($path){
    $base = base_url('views/styles/');
    require $base . $path;
}

function abort($statusCode = 404, $errorMessage='Page not found'){
    $data = [
        'errorCode' => $statusCode,
        'errorMessage' => $errorMessage,
    ];
    view('error.php', $data);
    die();
}

function isAjax()
{
    return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}