<?php

use Core\Validator;

test('validates non-empty string', function (){
    expect(Validator::string('hello world'))->toBeTrue();
    expect(Validator::string(''))->toBeFalse();
    expect(Validator::string('   '))->toBeFalse();
});

test('checks min and max string length', function (){
    expect(Validator::string('abc', 5))->toBeFalse();
    expect(Validator::string('hello world', 1, 5))->toBeFalse();
    expect(Validator::string('hello', 1, 5))->toBeTrue();
});

test('validates email address', function (){
    expect(Validator::email('notanemail'))->toBeFalse();
    expect(Validator::email('mateen@test.com'))->toBeTrue();
});