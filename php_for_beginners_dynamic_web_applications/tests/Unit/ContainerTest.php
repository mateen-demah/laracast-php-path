<?php

use Core\Container;

# first pest test following the course episode
test('it can resolve something out of the container', function (){
    $container = new Container();

    $container->bind('foo', fn() => 'bar');

    $result = $container->resolve('foo');

    expect($result)->toEqual('bar');
});

test('throws when key is not bound', function (){
    $container = new Container();

    expect(fn() => $container->resolve('missing'))
        ->toThrow(Exception::class, 'No matching binding found for missing');
});