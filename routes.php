<?php

$router->setNamespace('\App\Controllers');
$router->get('/', 'Home@index');
$router->get('/about', 'AboutController@about');

// Star Wars Characters routes
$router->get('/characters', 'Characters@index');
$router->get('/characters/detail/(\d+)', 'Characters@detail');