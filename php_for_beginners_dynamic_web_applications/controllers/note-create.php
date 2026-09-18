<?php

$config = require 'config.php';
$db = new Database($config['database'], $config['database']['user'], $config['database']['password']);

$heading = 'Create Note';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = trim($_POST['body'] ?? '');

    if (strlen($body) === 0 || strlen($body) > 1000) {
        $errors['body'] = 'A body of no more than 1,000 characters is required.';
    }

    if (empty($errors)) {
        $db->query('INSERT INTO notes(body, user_id) VALUES(:body, :user_id)', [
            'body' => $_POST['body'],
            'user_id' => 1,
        ]);

        header('location: /notes');
        exit();
    }
}

require 'views/note-create.view.php';