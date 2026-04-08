
<?php

use Core\Database;



$config = require base_path('Config.php');
$db = new Database($config['database']);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 
    dd($_POST);
    $db->query('delete from notes where id=:id', [
        'id' => $_GET['id']
    ]);
} else {

    $notes  =  $db->query('select * from notes where user_id = 1;')->get();

    view('notes/index.view.php', [
        'heading' => 'Notes Page',
        'notes' => $notes
    ]);
}
