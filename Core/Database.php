<?php

namespace Core;

use PDO;

class Database
{
    private $connection;

    private $statement;
    public function __construct($config){
        $dsn = "mysql:" . http_build_query($config['db']['dsn'], "", ";");
        $this->connection = new PDO($dsn, $config['db']['username'], $config['db']['password']);
    }

    public function query($query, $params=[]){
        $this->statement = $this->connection->prepare($query);
        $this->statement->execute($params);

        return $this;
    }

    public function fetch(){
        return $this->statement->fetch(PDO::FETCH_ASSOC);
    }

    public function fetchAll(){
        return $this->statement->fetchAll(PDO::FETCH_ASSOC);
    }

}