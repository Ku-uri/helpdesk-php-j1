# Recette fonctionnelle – Jour 5

Projet : Helpdesk – Gestion des tickets
Branche : `j5`
Environnement : PHP 8.6 (CLI), MySQL 9.7 (WampServer), serveur intégré `php -S localhost:8000 -t public`
Données : base initialisée avec `database/schema.sql` puis `php database/seed.php` (comptes et tickets fictifs)

Statuts utilisés : **PASS** (conforme), **FAIL** (non conforme), **BLOCKED** (impossible à tester), **N/A** (hors périmètre).

## 1. Pages et actions disponibles

| Page | Méthode | Rôle | Accès |
|---|---|---|---|
| `/login.php` | GET / POST | Formulaire de connexion | Public |
| `/index.php` | GET | Liste des tickets et formulaire de création | Connecté |
| `/create-ticket.php` | POST | Création d'un ticket | Connecté |
| `/ticket.php?id=X` | GET | Détail d'un ticket | Connecté, propriétaire ou technicien/admin |
| `/change-status.php` | POST | Changement de statut | Technicien ou admin |
| `/logout.php` | POST | Déconnexion | Connecté |

## 2. Scénarios de recette

Chaque scénario a été exécuté une première fois sur la version issue du Jour 4, puis rejoué après les corrections (colonne « Statut final »).

| ID | Scénario | Étapes | Résultat attendu | Résultat observé | Statut initial | Statut final | Preuve |
|---|---|---|---|---|---|---|---|
| REC-01 | Ouverture de l'application | Ouvrir `http://localhost:8000/` | La page d'accueil s'affiche sans erreur | Redirection vers la page de connexion, affichée sans erreur | PASS | PASS | `captures/j5-rec-01-accueil.png` |
| REC-02 | Affichage de la liste | Se connecter avec `noah@helpdesk.local` | Les tickets existants sont affichés | Les tickets de Noah s'affichent avec priorité, statut, demandeur et date | PASS | PASS | `captures/j5-rec-02-liste.png` |
| REC-03 | Création valide | Titre « Souris », description « La souris ne répond plus », priorité basse | Le ticket est enregistré et identifiable | Redirection vers le détail, message « Le ticket #N a bien été créé. », ligne présente dans la table `tickets` avec le statut `ouvert` | PASS | PASS | `captures/j5-rec-03-creation.png` + phpMyAdmin |
| REC-04a | Création invalide : titre vide et description trop courte | Titre vide, description « court » | Les champs sont signalés, aucun ticket créé | **Initial** : un seul message en haut de page (titre), saisie perdue. **Final** : les deux erreurs s'affichent sous leurs champs, la saisie est conservée, aucun ticket créé | FAIL (ANO-02) | PASS | `captures/j5-rec-04-creation-invalide.png` |
| REC-04b | Création invalide : titre de 200 caractères | Coller un titre de 200 caractères | Le titre est refusé avec un message clair | **Initial** : page « Une erreur technique est survenue » (erreur 500), exception SQL `Data too long` dans les logs. **Final** : message « Le titre ne doit pas dépasser 180 caractères. » sous le champ | FAIL (ANO-01) | PASS | Test `tests/ticket-service.php` (cas 5) |
| REC-04c | Création invalide : priorité inconnue | Envoyer `priority=urgentissime` | La priorité est refusée | Message « Priorité invalide. », aucun ticket créé | PASS | PASS | Test `tests/ticket-service.php` (cas 4) |
| REC-05 | Détail d'un ticket | Cliquer sur un ticket de la liste | Les données du ticket sélectionné sont affichées | Titre, description, priorité, statut, demandeur et date du bon ticket | PASS | PASS | `captures/j5-rec-03-creation.png` (détail affiché après la création) et `captures/j5-rec-07-statut.png` |
| REC-06 | Identifiant inexistant | Ouvrir `ticket.php?id=9999` puis `ticket.php?id=abc` | Une réponse contrôlée est présentée | Code 404 « Le ticket #9999 n'existe pas. » ; code 400 « Identifiant de ticket invalide. » ; aucune erreur technique | PASS | PASS | `captures/j5-rec-06-inexistant.png` |
| REC-07 | Changement de statut | Connecté en technicien, passer le ticket #1 en « En cours » | Le statut est modifié et enregistré | Message « Le statut du ticket a été mis à jour. », badge « En cours », valeur `en_cours` en base. Un client qui tente l'action est refusé. Un statut inconnu est refusé | PASS | PASS | `captures/j5-rec-07-statut.png` |
| REC-08 | Accès non autorisé | Sans session : ouvrir `index.php`. Connecté en Noah : ouvrir le ticket d'Alice | Une page protégée n'est pas accessible | Sans session : redirection vers `login.php`. Ticket d'un autre utilisateur : « Vous n'avez pas accès à ce ticket. » (**initial** code 404, **final** code 403) | PASS (ANO-03) | PASS | `captures/j5-rec-08-acces-refuse.png` |
| REC-09 | Déconnexion | Cliquer sur « Déconnexion » puis ouvrir `index.php` | La session est détruite | Redirection vers la page de connexion | PASS | PASS | Note |

Scénario hors périmètre : **l'assignation d'un ticket à un technicien** n'a pas été développée (N/A, voir les limites connues du README).

## 3. Fiche d'anomalies

| ID | Comportement observé | Comportement attendu | Reproduction | Couche responsable | Correction | Vérification | Commit |
|---|---|---|---|---|---|---|---|
| ANO-01 | Un titre de plus de 180 caractères provoque une erreur technique (500). L'exception `SQLSTATE[22001] Data too long for column 'title'` apparaît dans les logs | Le titre trop long est refusé avec un message compréhensible | Créer un ticket avec un titre de 200 caractères | **Service** : la règle de longueur n'était pas vérifiée avant l'appel au repository | `TicketService::createTicket()` refuse un titre de plus de 180 caractères (`TITLE_MAX_LENGTH`) | REC-04b rejoué : message sous le champ, aucun ticket créé. REC-03 (création valide) toujours PASS | `fix(service): validate title length and collect all errors` |
| ANO-02 | En cas d'erreur, un seul message s'affiche en haut de la page et la saisie est perdue | Toutes les erreurs s'affichent à côté de leur champ et la saisie est conservée | Créer un ticket avec un titre vide et une description de 5 caractères | **Service** (arrêt à la première erreur) et **View** (pas d'affichage par champ) | Le service rassemble toutes les erreurs dans une `ValidationException` ; la page conserve les erreurs et la saisie en session pour un seul affichage ; le template affiche les messages sous les champs | REC-04a rejoué : 2 erreurs sous les champs, saisie conservée, messages effacés après rechargement. REC-03 toujours PASS | `fix(service): validate title length and collect all errors` + `fix(ui): show field errors, return 403 and add badges` |
| ANO-03 | L'accès au ticket d'un autre utilisateur renvoie le code HTTP 404 | Le code 403 (accès interdit) | Connecté en Noah, ouvrir `ticket.php?id=2` | **Controller** : un seul code d'erreur pour tous les cas | Le contrôleur indique le code adapté : 403 accès refusé, 404 ticket introuvable, 422 données invalides | REC-08 rejoué : code 403. REC-06 toujours en 404 | `fix(ui): show field errors, return 403 and add badges` |
| ANO-04 | Le service ignore le résultat de `update()` : un message de succès pourrait s'afficher alors que rien n'a été enregistré | Une erreur est signalée si la modification n'est pas enregistrée | Test avec un repository dont `update()` échoue (`tests/TicketServiceTest.php`) | **Service** | Nouvelle méthode privée `save()` qui lance une exception si `update()` retourne `false` | Test dédié : « la modification n'a pas été enregistrée ». REC-07 toujours PASS | `fix(service): validate title length and collect all errors` |
| ANO-05 | Réimporter `schema.sql` supprime toutes les tables et leurs données (`DROP TABLE`) | Le script peut être relancé sans perte de données | Importer deux fois `schema.sql` après avoir créé des tickets | **Base de données** (script SQL) | Suppression des `DROP TABLE`, utilisation de `CREATE TABLE IF NOT EXISTS`, index déclarés dans les tables | Import réalisé deux fois de suite sans erreur ni perte de données | `fix(database): make schema import safe to replay` |
| ANO-06 | Statuts et priorités affichés en codes bruts (`en_cours`), sans distinction visuelle ; le tableau déborde sur petit écran ; pas de lien « Tickets » dans la barre de navigation | Interface lisible et utilisable sur une largeur réduite | Ouvrir la liste sur un écran étroit | **View** | Badges Bootstrap avec libellé texte (classe `TicketBadge`), tableau dans `table-responsive`, lien « Tickets » dans la navigation, libellés lisibles dans les listes déroulantes | Liste et détail vérifiés, navigation liste / détail / création testée, affichage sur une largeur réduite (`captures/j5-ui-ecran-etroit.png`) : le formulaire passe au-dessus de la liste et le tableau défile horizontalement | `fix(ui): show field errors, return 403 and add badges` |

## 4. Non-régression

Après les corrections, l'ensemble des tests a été rejoué :

```bash
php tests/database-connection.php
php tests/ticket-crud.php
php tests/ticket-service.php
php tests/authentication.php
php tests/security.php
php tests/TicketRepositoryTest.php
php tests/TicketServiceTest.php
php tests/TicketControllerTest.php
```

Résultat : tous les tests affichent « Tous les tests … sont passés ». Les tests et démos des Jours 1 et 2 fonctionnent également.

## 5. Limites connues

- L'assignation d'un ticket à un technicien n'est pas disponible dans l'interface.
- La modification du titre ou de la description et la suppression d'un ticket existent dans le service et le repository, mais pas dans l'interface.
- Pas de recherche, de filtres ni de pagination (parties complémentaires non réalisées).
