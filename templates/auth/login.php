<?php

use App\Security\Html;

require __DIR__ . '/../layout/header.php';

?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-4">Connexion</h1>

                <?php if ($error !== null): ?>
                    <div class="alert alert-danger"><?= Html::escape($error) ?></div>
                <?php endif; ?>

                <form method="post" action="/login.php">
                    <input type="hidden" name="csrf_token" value="<?= Html::escape($csrfToken) ?>">

                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse e-mail</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?= Html::escape($email) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
