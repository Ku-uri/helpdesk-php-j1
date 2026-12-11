# Revue de sécurité – Jour 5

Projet : Helpdesk – Gestion des tickets
Branche : `j5`

## 1. Checklist

| # | Contrôle | État | Où / comment | Preuve |
|---|---|---|---|---|
| 1 | Requêtes PDO préparées pour les données saisies | Conforme | Toutes les requêtes de `TicketRepository` et `UserRepository` utilisent `prepare()` et des paramètres nommés (`:id`, `:email`…). Seule `findAll()` utilise `query()`, sans aucune donnée variable. `ATTR_EMULATE_PREPARES` est à `false` : les requêtes sont réellement préparées par MySQL | `tests/security.php` (cas 2 : injection stockée comme texte, `' OR '1'='1` ne connecte personne) |
| 2 | Données affichées échappées avec `htmlspecialchars` | Conforme | `Html::escape()` (`ENT_QUOTES`, `UTF-8`) est utilisé pour chaque donnée affichée dans `templates/` ; les badges passent aussi par `Html::escape()` | `tests/security.php` (cas 5) ; un titre `<b>test</b>` s'affiche comme du texte |
| 3 | Champs obligatoires contrôlés côté serveur | Conforme | `TicketService::createTicket()` vérifie le titre (obligatoire, 180 caractères maximum) et la description (10 caractères minimum), même si le formulaire est envoyé sans passer par le navigateur | `tests/ticket-service.php` (cas 2, 3 et 5) |
| 4 | Statut et priorité limités à une liste autorisée | Conforme | Listes `Ticket::STATUSES` et `Ticket::PRIORITIES` vérifiées dans le service, et colonnes `ENUM` en base | `tests/ticket-service.php` (cas 4) ; `tests/security.php` (cas 9 : statut `supprime` refusé) |
| 5 | Erreurs techniques non affichées à l'utilisateur | Conforme | `config/bootstrap.php` désactive `display_errors` et installe un gestionnaire d'exceptions qui journalise le détail et affiche un message générique. `Database` remplace l'erreur PDO par « Connexion à la base de données impossible. » | `tests/database-connection.php` (cas 2 à 4) |
| 6 | Identifiants MySQL absents du dépôt | Conforme | Les identifiants sont dans `.env`, exclu par `.gitignore`. Seul `.env.example` (valeurs fictives) est versionné | `git check-ignore -v .env` ; `.env` absent sur GitHub |
| 7 | Mots de passe hachés et pages protégées | Conforme | `password_hash()` (seed) et `password_verify()` (`AuthService`). `Auth::requireLogin()` en tête de chaque page privée. Identifiant de session régénéré après connexion, cookie `HttpOnly` et `SameSite=Lax`, session détruite à la déconnexion | `tests/authentication.php` ; recette REC-08 et REC-09 |
| 8 | Méthode POST et protection CSRF pour les modifications | Conforme | `create-ticket.php`, `change-status.php` et `logout.php` refusent tout sauf POST (code 405). Tous les formulaires contiennent un jeton CSRF vérifié avec `hash_equals()` (code 403 sinon) | `tests/security.php` (cas 3 et 4) |
| 9 | Contrôle des droits côté serveur | Conforme | `TicketService` vérifie qu'un client n'accède qu'à ses propres tickets et que seuls les techniciens et administrateurs modifient un statut | `tests/security.php` (cas 6 et 7) ; recette REC-07 et REC-08 |

## 2. Tests réalisés

| Test demandé | Résultat |
|---|---|
| Chaîne contenant des apostrophes | `L'écran ne s'allume pas` est enregistré et relu à l'identique |
| Caractères HTML dans le titre | `<script>…</script>` et `<b>…</b>` s'affichent comme du texte, sans être interprétés |
| Priorité ou statut non prévu | `urgentissime` et `supprime` sont refusés, rien n'est modifié en base |
| Erreur de base de données | Avec un mauvais nom de base ou mot de passe, le message est « Connexion à la base de données impossible. », sans identifiant ni requête |

## 3. Corrections effectuées

- **ANO-01** : un titre trop long provoquait une erreur SQL (500). Le service vérifie désormais la longueur maximale, ce qui évite d'envoyer à la base une valeur qu'elle refuserait.
- **ANO-03** : l'accès au ticket d'un autre utilisateur renvoie maintenant le code HTTP 403 au lieu de 404.
- **ANO-04** : une modification non enregistrée en base est maintenant signalée comme une erreur au lieu d'afficher un message de succès.

## 4. Limites connues

- Le cookie de session n'a pas l'option `Secure`, car l'application tourne en HTTP en local. En production, il faudrait passer en HTTPS et activer cette option.
- Il n'y a pas de limitation du nombre de tentatives de connexion (protection contre le « brute force »).
- Les erreurs techniques sont journalisées dans le terminal du serveur PHP, sans fichier de journal dédié.
- Le jeton CSRF est le même pendant toute la session : il n'est pas renouvelé à chaque formulaire.
