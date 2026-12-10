# Helpdesk - Gestion des tickets

Projet PHP orienté objet réalisé dans le cadre du TP à l'IPSSI Nice.

## Description

Application de gestion de tickets pour un service informatique (Helpdesk).
Un demandeur (client) crée des tickets pour signaler un problème. Les tickets peuvent être consultés, assignés à un technicien, commentés et fermés.

Depuis le Jour 3, l'application est organisée en **couches** :

| Couche | Dossier | Rôle |
|---|---|---|
| Entités | `src/Entities/` | Représentent les données (Ticket, User, Client, Technician, Comment) |
| Repository | `src/Repositories/` | Stocke et retrouve les tickets (ici en mémoire, dans un tableau PHP) |
| Service | `src/Services/` | Applique les règles métier |
| Contrôleur | `src/Controllers/` | Reçoit les actions, appelle le service et gère les erreurs |

> Le contrôleur coordonne, le service décide et le repository accède aux données.

## Prérequis

- PHP 8.6.0 ou supérieur
- Composer (pour l'autoloader)

## Installation

```bash
composer dump-autoload
```

Cette commande génère le dossier `vendor/` et le fichier `vendor/autoload.php`, qui charge automatiquement les classes (le dossier `vendor/` n'est pas versionné, voir `.gitignore`).

## Lancer l'application

```bash
php public/index.php
```

Ce fichier charge l'autoloader, instancie le repository, le service et le contrôleur, puis exécute le scénario complet :

1. Création d'un utilisateur demandeur
2. Création de deux tickets (« Écran noir au démarrage » et « Problème de messagerie »)
3. Affichage de la liste des tickets
4. Consultation du premier ticket
5. Fermeture du premier ticket
6. Nouvel affichage de la liste et vérification du statut `ferme`
7. Tentative de fermer une seconde fois le premier ticket : le service refuse l'opération

## Structure du projet

```
helpdesk/
├── public/
│   └── index.php                        # Point d'entrée : scénario complet
├── src/
│   ├── Entities/
│   │   ├── User.php                     # Classe abstraite - utilisateur de base
│   │   ├── Client.php                   # Hérite de User - crée des tickets
│   │   ├── Technician.php               # Hérite de User - résout les tickets
│   │   ├── Ticket.php                   # Ticket de support (implémente NotifiableInterface)
│   │   └── Comment.php                  # Commentaire (implémente NotifiableInterface)
│   ├── Contract/
│   │   └── NotifiableInterface.php      # Interface pour les objets notifiables
│   ├── Repositories/
│   │   ├── TicketRepositoryInterface.php  # Contrat du stockage des tickets
│   │   └── InMemoryTicketRepository.php   # Stockage en mémoire (tableau PHP)
│   ├── Services/
│   │   └── TicketService.php            # Règles métier des tickets
│   ├── Controllers/
│   │   └── TicketController.php         # Actions : liste, détail, création, fermeture
│   ├── Exceptions/
│   │   └── TicketNotFoundException.php  # Erreur : ticket introuvable
│   ├── examples/
│   │   ├── demo_relations.php           # Démo des relations entre objets
│   │   ├── demo_inheritance.php         # Démo de l'héritage
│   │   └── demo_polymorphism.php        # Démo du polymorphisme
│   ├── Computer.php                     # Ordinateur avec DateTimeImmutable
│   ├── EmailValidator.php               # Validation d'email (méthode statique)
│   └── HelpDeskConfig.php               # Constantes de configuration
├── tests/
│   ├── TicketRepositoryTest.php         # Tests du repository
│   ├── TicketServiceTest.php            # Tests du service et des règles métier
│   ├── TicketControllerTest.php         # Tests du contrôleur
│   ├── TicketTest.php                   # Tests des relations (Jour 2)
│   ├── UserTest.php                     # Tests de l'héritage (Jour 2)
│   ├── NotificationTest.php             # Tests du polymorphisme (Jour 2)
│   ├── test-ticket.php                  # Tests de Ticket (Jour 1)
│   ├── test-ticket-list.php             # Tests avec tableaux de tickets (Jour 1)
│   ├── test-email-validator.php         # Tests de validation d'email (Jour 1)
│   ├── test-computer.php                # Tests de Computer (Jour 1)
│   └── test-config.php                  # Tests de HelpDeskConfig (Jour 1)
├── docs/
├── composer.json                        # Autoload PSR-4 : App\ -> src/
├── .gitignore
└── README.md
```


## Tests disponibles

Chaque test utilise `assert()` et affiche un message de réussite à la fin.

```bash
# Jour 3
php tests/TicketRepositoryTest.php
php tests/TicketServiceTest.php
php tests/TicketControllerTest.php

# Jour 2
php tests/TicketTest.php
php tests/UserTest.php
php tests/NotificationTest.php

# Jour 1
php tests/test-ticket.php
php tests/test-ticket-list.php
php tests/test-email-validator.php
php tests/test-computer.php
php tests/test-config.php
```

| Fichier | Ce qu'il vérifie |
|---|---|
| `TicketRepositoryTest.php` | Enregistrer, retrouver, lister et supprimer des tickets ; cas d'un identifiant inexistant |
| `TicketServiceTest.php` | Statut initial `ouvert`, consultation, fermeture, suppression, erreur sur un ticket inexistant |
| `TicketControllerTest.php` | Les actions du contrôleur et le respect des règles métier (ticket déjà fermé, titre vide, ticket inexistant) |

## Lancer les démos

```bash
php src/examples/demo_relations.php
php src/examples/demo_inheritance.php
php src/examples/demo_polymorphism.php
```

## Difficultés rencontrées

- **Passage des `require_once` aux namespaces** : un `use` ne charge pas le fichier, il indique seulement le nom complet de la classe. Il a fallu mettre en place l'autoloader Composer pour que les classes soient trouvées.
- **Installation de Composer** : PHP avait été installé à partir d'un zip, sans fichier `php.ini`. Il a fallu créer ce fichier et activer les extensions `openssl`, `zip`, `mbstring` et `curl`.
- **Classes natives dans un namespace** : dans un fichier avec namespace, `DateTimeImmutable` ou `InvalidArgumentException` doivent être importées avec `use`, sinon PHP les cherche dans le namespace du fichier.
- **Correspondance namespace / dossier** : le namespace doit suivre exactement le chemin du dossier (PSR-4). Par exemple, le dossier ne devait pas s'appeler `Exceptions.php` mais `Exceptions`.
- **Statuts incohérents** : `close()` mettait `closed` alors que les statuts autorisés étaient en français. Tout a été harmonisé avec `ferme`.

## Choix de conception

- **Séparation en couches** : chaque classe a une seule responsabilité. Le repository ne contient aucune règle métier, le contrôleur ne contient ni règle métier ni accès direct aux données.
- **Interface pour le repository** : le service dépend de `TicketRepositoryInterface` et non de la classe concrète. On pourra remplacer le stockage en mémoire par un repository MySQL sans modifier le service.
- **Injection par le constructeur** : le service reçoit le repository et le contrôleur reçoit le service dans leur constructeur (`private` dans les paramètres du constructeur).
- **Exception dédiée** : `TicketNotFoundException` rend l'erreur « ticket introuvable » explicite et facile à attraper.
- **Le statut initial est imposé par le service** : `createTicket()` ne prend pas de statut en paramètre, pour qu'un ticket soit toujours créé avec le statut `ouvert`.
- **Gestion des erreurs dans le contrôleur** : il attrape les exceptions du service, affiche leur message d'origine et retourne `null`, sans masquer la cause de l'erreur.
- **User est une classe abstraite** : on ne crée jamais un « utilisateur générique », seulement des `Client` ou des `Technician`.
- **Tests séparés des démos** : les tests vérifient automatiquement avec `assert()`, les démos montrent le résultat avec `echo`.
