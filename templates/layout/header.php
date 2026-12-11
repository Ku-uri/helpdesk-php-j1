<?php

use App\Security\Html;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::escape($pageTitle ?? 'Helpdesk') ?> - Helpdesk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/index.php">Helpdesk</a>
        <?php if (isset($currentUser)): ?>
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/index.php">Tickets</a>
                </li>
            </ul>
            <div class="d-flex flex-wrap align-items-center gap-3 text-white">
                <span><?= Html::escape($currentUser['firstname'] . ' ' . $currentUser['lastname']) ?> (<?= Html::escape($currentUser['role']) ?>)</span>
                <form method="post" action="/logout.php" class="m-0">
                    <input type="hidden" name="csrf_token" value="<?= Html::escape($csrfToken) ?>">
                    <button type="submit" class="btn btn-outline-light btn-sm">Déconnexion</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</nav>
<main class="container">
    <?php foreach ($flashes ?? [] as $flash): ?>
        <div class="alert alert-<?= Html::escape($flash['type']) ?>"><?= Html::escape($flash['message']) ?></div>
    <?php endforeach; ?>
