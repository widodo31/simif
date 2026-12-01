<?php
require_once __DIR__ . '/../app/models/user.php';

$userModel = new User();
$user = $userModel->findByUsername('widodo');
var_dump($user);
