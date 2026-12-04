<?php

use Core\App;
use Core\Container;
use Core\Database;

$container = new Container();

$container->bind('Core\Database', function (){
    static $db = null;

    if($db === null){
        $config = require base_url("config.php");
        $db = new Database($config);
    }

    return $db;
});

App::setContainer($container);