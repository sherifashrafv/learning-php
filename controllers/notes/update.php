<?php 
use Core\App;
use Core\Database;
use Core\Validator;


// find corespanding note

$db = App::resolve(Database::class);


$note = $db->query(
    'select * from notes where id= :id',
    [
        'id' => $_POST['id'],
    ]
)->findOrFail();




// authorize the current user to edit this note

$currentUserId = 1;

authorize($note['user_id'] === $currentUserId);

// validate the form

$errors = [];

if (!Validator::string($_POST['body'], 1, 1000)) {
    $errors['body'] = 'Body must be between 1 and 1000 characters';
}

if (!empty($errors)) {
    return   view('notes/edit.view.php', [
        'heading' => 'Edit Note',
        'errors' => $errors
    ]);
}


$db->query('update notes set body = :body where id = :id', [ 
    'body' => $_POST['body'],
    'id' => $_POST['id'],
]);

header('location: /notes');
exit();


