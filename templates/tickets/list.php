<?php

use App\Security\Html;

require __DIR__ . '/../layout/header.php';

?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5 mb-3">Nouveau ticket</h2>

                <form method="post" action="/create-ticket.php">
                    <input type="hidden" name="csrf_token" value="<?= Html::escape($csrfToken) ?>">

                    <div class="mb-3">
                        <label for="title" class="form-label">Titre</label>
                        <input type="text" id="title" name="title" class="form-control" maxlength="180" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="priority" class="form-label">Priorité</label>
                        <select id="priority" name="priority" class="form-select">
                            <?php foreach ($priorities as $priority): ?>
                                <option value="<?= Html::escape($priority) ?>" <?= $priority === 'normale' ? 'selected' : '' ?>><?= Html::escape($priority) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Créer le ticket</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <h1 class="h4 mb-3"><?= Html::escape($pageTitle) ?> (<?= count($tickets) ?>)</h1>

        <?php if ($tickets === []): ?>
            <p class="text-muted">Aucun ticket pour le moment.</p>
        <?php else: ?>
            <table class="table table-striped table-hover bg-white shadow-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Titre</th>
                        <th>Priorité</th>
                        <th>Statut</th>
                        <th>Demandeur</th>
                        <th>Créé le</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td><?= $ticket->getId() ?></td>
                            <td><a href="/ticket.php?id=<?= $ticket->getId() ?>"><?= Html::escape($ticket->getTitle()) ?></a></td>
                            <td><?= Html::escape($ticket->getPriority()) ?></td>
                            <td><?= Html::escape($ticket->getStatus()) ?></td>
                            <td><?= Html::escape($ticket->getCreator()->getFullName()) ?></td>
                            <td><?= Html::escape($ticket->getCreatedAt() ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
