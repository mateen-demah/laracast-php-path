<?php

use Core\Authenticator;
use Core\Validator;

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$errors = [];

if(!Validator::email($email)){
    $errors['email'] = 'Please provide a valid email address.';
}

if(!Validator::string($password)){
    $errors['password'] = 'Please provide a valid password.';
}

if(!empty($errors)){
    return view('session/create.view.php', [
        'errors' => $errors
    ]);
}

$signedIn = (new Authenticator)->attempt($email, $password);

if(!$signedIn){
    return view('session/create.view.php', [
        'errors' => [
            'email' => 'No matching account found for that email address and password.'
        ]
    ]);
}

redirect('/');