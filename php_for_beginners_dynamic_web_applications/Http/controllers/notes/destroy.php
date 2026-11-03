<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);
$currentUserId = $_SESSION['user']['id'];
$note_id = $_POST['id'];

$note = $db->query('select * from notes where id = :id', [
    'id' => $note_id
])->findOrFail();

authorize($note['user_id'] == $currentUserId);

$db->query('delete from notes where id = :id', [
    'id' => $note_id
]);

redirect('/notes');