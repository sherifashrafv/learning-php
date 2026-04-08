<?php

use Core\Database;

$config = require base_path('Config.php');


$db = new Database($config['database']);
$currentUserId = 1;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $note = $db->query(
        'select * from notes where user_id = :user_id and id = :id;',
        [
            'id' => $_GET['id'],
            'user_id' => 1,
        ]
    )->findOrFail();

    authorize($note['user_id'] === $currentUserId);



    $db->query('delete from notes where id=:id', [
        'id' => $_GET['id']
    ]);
    header("location: /notes");
    exit();
} else {

    $note = $db->query(
        'select * from notes where user_id = :user_id and id = :id;',
        [
            'id' => $_GET['id'],
            'user_id' => 1,
        ]
    )->findOrFail();

    authorize($note['user_id'] === $currentUserId);

    view('notes/show.view.php', [
        'heading' => 'note page',
        'note' => $note
    ]);
}
