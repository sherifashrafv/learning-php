<?php 
 use Core\App;
 use Core\Database;
 use Core\Validator;




$db =  App::resolve(Database::class);

$email = $_POST['email'];
$password = $_POST['password'];

    // validate the form

    $errors = [];
    if(!Validator::email($email)) {
        $errors['email'] = 'Please enter a valid email address';
    }
    if(!Validator::string($password)) {
        $errors['password'] = 'Please enter a valid password';
    }

    if(! empty($errors)) {
        return view('sessions/create.view.php', [
            'errors' => $errors
        ]);
    }   

    // match the user credentials
    $user = $db->query("select * from users where email = :email" , [
        'email' => $email
    ])->find();

    if ($user && password_verify($password, $user['password'])) {
        login($user);

        header('location: /');
        exit();
    }

    $errors['email'] = 'These credentials do not match our records.';

    return view('sessions/create.view.php', [
        'errors' => $errors
    ]);