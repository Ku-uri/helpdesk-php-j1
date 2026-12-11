<?php

require __DIR__ . '/../config/bootstrap.php';

use App\Controllers\AuthController;
use App\Http\Request;
use App\Repositories\UserRepository;
use App\Security\Csrf;
use App\Services\AuthService;

Request::requirePost();
Csrf::check();

$authController = new AuthController(new AuthService(new UserRepository()));
$authController->logout();

Request::redirect('/login.php');
