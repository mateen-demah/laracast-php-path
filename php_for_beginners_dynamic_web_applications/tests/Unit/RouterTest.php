<?php

use Core\Router;

test('router registers routes and middleware', function (){
    $router = new Router();

    $router->get('/notes', 'notes/index.php')->only('auth');
    $router->post('/notes', 'notes/store.php')->only('auth');
    $router->get('/login', 'session/create.php')->only('guest');

    $routes = $router->routes();

    expect($routes)->toHaveCount(3);
    expect($routes[0]['uri'])->toBe('/notes');
    expect($routes[0]['method'])->toBe('GET');
    expect($routes[0]['middleware'])->toBe('auth');
    expect($routes[2]['middleware'])->toBe('guest');
});