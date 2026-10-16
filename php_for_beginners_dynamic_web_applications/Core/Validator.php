<?php

namespace Core;

class Validator
{
    # static so we dont need to instantiate Validator - same as static methods in dart
    public static function string($value, $min = 1, $max = INF){
        $value = trim($value);

        return strlen($value) >= $min && strlen($value) <= $max;
    }

    public static function email($value){
        return (bool) filter_var($value, FILTER_VALIDATE_EMAIL);
    }
}