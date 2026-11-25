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

function is_ajax()
{
    return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}