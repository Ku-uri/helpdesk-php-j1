<?php

use App\Security\Html;
use App\View\TicketBadge;

require __DIR__ . '/../layout/header.php';

$selectedPriority = $old['priority'] ?? 'normale';

?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5 mb-3">Nouveau ticket</h2>

                <?php if (isset($errors['form'])): ?>
                    <div class="alert alert-danger"><?= Html::escape($errors['form']) ?></div>
                <?php endif; ?>

                <form method="post" action="/create-ticket.php" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= Html::escape($csrfToken) ?>">

                    <div class="mb-3">
                        <label for="title" class="form-label">Titre</label>
                        <input type="text" id="title" name="title" maxlength="<?= $titleMaxLength ?>" required
                               class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>"
                               value="<?= Html::escape($old['title'] ?? '') ?>">
                        <?php if (isset($errors['title'])): ?>
                            <div class="invalid-feedback"><?= Html::escape($errors['title']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" rows="4" required
                                  class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= Html::escape($old['description'] ?? '') ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <div class="invalid-feedback"><?= Html::escape($errors['description']) ?></div>
                        <?php else: ?>
                            <div class="form-text">Au moins <?= $descriptionMinLength ?> caractères.</div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="priority" class="form-label">Priorité</label>
                        <select id="priority" name="priority" class="form-select <?= isset($errors['priority']) ? 'is-invalid' : '' ?>">
                            <?php foreach ($priorities as $priority): ?>
                                <option value="<?= Html::escape($priority) ?>" <?= $priority === $selectedPriority ? 'selected' : '' ?>><?= Html::escape(TicketBadge::priorityLabel($priority)) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['priority'])): ?>
                            <div class="invalid-feedback"><?= Html::escape($errors['priority']) ?></div>
                        <?php endif; ?>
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
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle bg-white shadow-sm">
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
                                <td><?= TicketBadge::priority($ticket->getPriority()) ?></td>
                                <td><?= TicketBadge::status($ticket->getStatus()) ?></td>
                                <td><?= Html::escape($ticket->getCreator()->getFullName()) ?></td>
                                <td class="text-nowrap"><?= Html::escape($ticket->getCreatedAt() ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
