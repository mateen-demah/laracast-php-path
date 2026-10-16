<?php

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];

$routes = [
    '/' => 'Http/controllers/index.php',
    '/about' => 'Http/controllers/about.php',
    '/notes' => 'Http/controllers/notes/index.php',
    '/note' => 'Http/controllers/notes/show.php',
    '/notes/create' => 'Http/controllers/notes/create.php',
    '/contact' => 'Http/controllers/contact.php'
];

if(array_key_exists($uri, $routes)){
    require base_path($routes[$uri]);
} else {
    abort();
}