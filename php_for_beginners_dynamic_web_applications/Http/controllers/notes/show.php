<?php

use Core\Database;

$config = require base_path('config.php');
$db = new Database($config['database'], 'root', 'password');

$currentUserId = 1;
$note_id = $_GET['id'] ?? null;

$note = $db->query('select * from notes where id = :id', [
    'id' => $note_id
])->findOrFail();

authorize((int) $note['user_id'] === $currentUserId);

view('notes/show.view.php', [
    'heading' => 'Note',
    'note' => $note,
]);