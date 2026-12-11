<?php

require __DIR__ . '/../config/bootstrap.php';

use App\Controllers\AuthController;
use App\Http\Request;
use App\Repositories\UserRepository;
use App\Security\Auth;
use App\Security\Csrf;
use App\Services\AuthService;

if (Auth::user() !== null) {
    Request::redirect('/index.php');
}

$error = null;
$email = '';

if (Request::isPost()) {
    Csrf::check();

    $email = Request::post('email');
    $password = Request::post('password', false);

    $authController = new AuthController(new AuthService(new UserRepository()));

    if ($authController->login($email, $password)) {
        Request::redirect('/index.php');
    }

    $error = 'E-mail ou mot de passe incorrect.';
}

$csrfToken = Csrf::token();
$pageTitle = 'Connexion';

require __DIR__ . '/../templates/auth/login.php';
