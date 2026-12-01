<?php
session_start();
require_once __DIR__ . '/../app/core/router.php';
require_once __DIR__ . '/../app/controllers/authController.php';

// Membuat Object router
$router = new Router();

//Mendaftarka route
require_once __DIR__ . '/../routes/web.php';

//var_dump($router);

//Menjalankan Router
$router->dispatch();