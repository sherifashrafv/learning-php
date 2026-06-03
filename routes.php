<?php

// routes

$router->get('/', "controllers/index.php");

$router->get('/about', "controllers/about.php");

$router->get('/contact', "controllers/contact.php");

$router->get('/notes', "controllers/notes/index.php")->only("auth");

$router->get('/note', "controllers/notes/show.php");

$router->get('/notes/edit', "controllers/notes/edit.php");

$router->patch('/note', "controllers/notes/update.php");

$router->post('/note', "controllers/notes/destroy.php");

$router->get('/note-create', "controllers/notes/create.php");


$router->get('/register', "controllers/registration/create.php")->only('guest');

$router->get('/login', "controllers/sessions/create.php")->only('guest');

$router->post('/sessions', "controllers/sessions/store.php")->only('guest');


$router->delete('/sessions', "controllers/sessions/destroy.php")->only('auth');

$router->post('/register', "controllers/registration/store.php");  

$router->post('/notes', "controllers/notes/store.php");