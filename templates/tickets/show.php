<?php

use App\Security\Html;
use App\View\TicketBadge;

require __DIR__ . '/../layout/header.php';

?>
<a href="/index.php" class="btn btn-link px-0 mb-3">&larr; Retour à la liste</a>

<?php if ($ticket === null): ?>
    <div class="alert alert-danger"><?= Html::escape($error) ?></div>
<?php else: ?>
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4">Ticket #<?= $ticket->getId() ?> - <?= Html::escape($ticket->getTitle()) ?></h1>

            <dl class="row mt-3">
                <dt class="col-sm-3">Description</dt>
                <dd class="col-sm-9"><?= nl2br(Html::escape($ticket->getDescription())) ?></dd>

                <dt class="col-sm-3">Priorité</dt>
                <dd class="col-sm-9"><?= TicketBadge::priority($ticket->getPriority()) ?></dd>

                <dt class="col-sm-3">Statut</dt>
                <dd class="col-sm-9"><?= TicketBadge::status($ticket->getStatus()) ?></dd>

                <dt class="col-sm-3">Demandeur</dt>
                <dd class="col-sm-9"><?= Html::escape($ticket->getCreator()->getFullName()) ?> (<?= Html::escape($ticket->getCreator()->getEmail()) ?>)</dd>

                <dt class="col-sm-3">Créé le</dt>
                <dd class="col-sm-9"><?= Html::escape($ticket->getCreatedAt() ?? '-') ?></dd>
            </dl>

            <?php if ($canChangeStatus): ?>
                <form method="post" action="/change-status.php" class="row g-2 align-items-end">
                    <input type="hidden" name="csrf_token" value="<?= Html::escape($csrfToken) ?>">
                    <input type="hidden" name="id" value="<?= $ticket->getId() ?>">

                    <div class="col-auto">
                        <label for="status" class="form-label">Modifier le statut</label>
                        <select id="status" name="status" class="form-select">
                            <?php foreach ($statuses as $status): ?>
                                <option value="<?= Html::escape($status) ?>" <?= $status === $ticket->getStatus() ? 'selected' : '' ?>><?= Html::escape(TicketBadge::statusLabel($status)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
