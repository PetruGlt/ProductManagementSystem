<?php

namespace Core;

class Router
{
    protected $routes = [];

    public function add($method, $uri, $controller_path){
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller_path
        ];
    }

    public function get($uri, $controller_path){
        $this->add("GET", $uri, $controller_path);
    }

    public function post($uri, $controller_path){
        $this->add("POST", $uri, $controller_path);
    }

    public function delete($uri, $controller_path){
        $this->add("DELETE", $uri, $controller_path);
    }

    public function put($uri, $controller_path){
        $this->add("PUT", $uri, $controller_path);
    }

    public function patch($uri, $controller_path){
        $this->add("PATCH", $uri, $controller_path);
    }

    public function route($method, $uri){
        foreach ($this->routes as $route){
            if($route['method'] == strtoupper($method) && $route['uri'] == $uri){
                return require base_url($route['controller']);
            }
        }
        abort();

    }

}