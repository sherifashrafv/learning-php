<?php


const BASE_PATH = __DIR__ . '/../';

require BASE_PATH . 'Core/functions.php';


spl_autoload_register(function ($class) {
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);

    $path = base_path($class . '.php');

    if (file_exists($path)) {
        require $path;
    }
});



$router = new \Core\Router();


$routes = require base_path('routes.php');

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];

$method = $_SERVER['REQUEST_METHOD'];

$router->route($uri, $method);

    // $config = require 'Config.php';
    // $db = new Database($config['database']);



    // $id = $_GET['id'] ?? null;
    
    // if (!$id) {
    //     echo "<li>Please provide a user ID</li>";
    //     exit;  
    // }
    
    // $query = "SELECT * FROM users where id = :id";
    // $user = $db->query($query, ['id' => $id])->fetch();
    
    // if ($user) {
    //     echo "<li>{$user['username']}</li>";
    // } else {
    //     echo "<li>User not found</li>";
    // }
    
    // dd($user);