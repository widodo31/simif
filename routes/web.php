<?php
$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'authenticate']);
$router->get('/dashboard', [DashboardController::class, 'index']);
$router->post('/logout', [AuthController::class, 'logout']);