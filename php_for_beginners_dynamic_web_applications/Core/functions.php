<?php

use Core\Response;

function dumpAndDie($value){
    echo '<pre>';
    var_dump($value);
    echo '</pre>';
    die();
}

function urlIs($value){
    return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === $value;
}

function abort($code = Response::NOT_FOUND){
    http_response_code($code);
    require base_path("views/{$code}.view.php");
    die();
}

function authorize($condition, $status = Response::FORBIDDEN){
    if(!$condition){
        abort($status);
    }
}

function base_path($path){
    return BASE_PATH . $path;
}

function view($path, $attributes = []){
    extract($attributes);
    require base_path('views/' . $path);
}

function redirect($path){
    header("location: {$path}");
    exit();
}

function old($key, $default = ''){
    return Core\Session::get('old')[$key] ?? $default;
}