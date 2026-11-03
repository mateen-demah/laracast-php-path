<?php

use Core\Database;
use Core\App;
use Core\Validator;

$db = App::resolve(Database::class);
$currentUserId = $_SESSION['user']['id'];
$note_id = $_POST['id'];

$note = $db->query('select * from notes where id = :id', [
    'id' => $note_id
])->findOrFail();

authorize($note['user_id'] == $currentUserId);

$errors = [];

if(!Validator::string($_POST['body'] ?? '', 1, 1000)){
    $errors['body'] = 'A body of no more than 1,000 characters is required.';
}

if(count($errors)){
    return view('notes/edit.view.php', [
        'heading' => 'Edit Note',
        'errors' => $errors,
        'note' => $note
    ]);
}

$db->query('update notes set body = :body where id = :id', [
    'id' => $note_id,
    'body' => $_POST['body']
]);

redirect('/notes');