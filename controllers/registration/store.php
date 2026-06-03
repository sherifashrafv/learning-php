<?php

    use Core\App;
    use Core\Database;
    use Core\Validator;

    $email = $_POST['email'];
    $password = $_POST['password'];


    // validate the form

    $errors = [];
    if(!Validator::email($email)) {
        $errors['email'] = 'Please enter a valid email address';
    }
    if(!Validator::string($password , 7 , 255)) {
        $errors['password'] = 'Please enter a valid password';
    }
    if(! empty($errors)) {
        return view('registration/create.view.php', [
            'errors' => $errors
        ]);
    }   
    // Check if the email is already in the database
    $db= App::resolve(Database::class) ;
    $user = $db->query("select * from users where email = :email" , [
        'email' => $email
    ])->find();

    if($user){
        $errors['email'] = 'This email is already registered. Please log in instead.';
        return view('registration/create.view.php', [
            'errors' => $errors
        ]);
    }else{ 
     // save to the database, log the user in, and redirect to the notes page
        $db->query("insert into users (email, password) values (:email, :password)" , [
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT) 
        ]);

        login($user);
        
        header('location: /notes');
        exit();
    }