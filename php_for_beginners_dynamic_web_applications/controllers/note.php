<?php


$heading = 'Note';
$hardCodedUserId = 1;
$note_id = $_GET['id'];


$config = require 'config.php';
$db = new Database($config['database']);

$note = $db->query("select * from notes where id = ?", [$note_id])->findOrFail();

authorize($note['user_id'] === $hardCodedUserId);

require 'views/note.view.php';