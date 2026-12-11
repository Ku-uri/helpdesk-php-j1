# Helpdesk - Gestion des tickets

Projet PHP orienté objet réalisé dans le cadre du TP à l'IPSSI Nice.

## Description

Application de gestion de tickets pour un service informatique (Helpdesk).
Un utilisateur se connecte, crée des tickets pour signaler un problème et suit leur avancement. Les techniciens consultent tous les tickets et modifient leur statut.

Depuis le Jour 4, les utilisateurs et les tickets sont enregistrés dans une base **MySQL**, et l'application est protégée par une **authentification**.

| Couche | Dossier | Rôle |
|---|---|---|
| Entités | `src/Entities/` | Représentent les données (Ticket, User, Client, Technician, Admin, Comment) |
| Repositories | `src/Repositories/` | Exécutent les requêtes SQL avec PDO (ou stockent en mémoire) |
| Services | `src/Services/` | Appliquent les règles métier et les droits d'accès |
| Contrôleurs | `src/Controllers/` | Reçoivent les actions, appellent les services et gèrent les erreurs |
| Pages | `public/` | Points d'entrée web : vérifient la session, le jeton CSRF et la méthode HTTP |
| Templates | `templates/` | Affichage HTML (Bootstrap 5), avec échappement des données |

> Le contrôleur coordonne, le service décide et le repository accède aux données.

## Prérequis

- PHP 8.4 ou supérieur (développé avec PHP 8.6)
- MySQL 8 ou supérieur, ou MariaDB (développé avec MySQL 9.7 de WampServer)
- Composer

### Extensions PHP nécessaires

À activer dans le `php.ini` (enlever le `;` devant la ligne) :

- `pdo_mysql` : connexion à MySQL avec PDO
- `mbstring` : calcul de la longueur des textes
- `openssl` et `zip` : nécessaires à Composer

Vérification :

```bash
php -r "print_r(PDO::getAvailableDrivers());"
```

Le résultat doit contenir `mysql`.

## Installation

### 1. Installer l'autoloader

```bash
composer dump-autoload
```

### 2. Créer la base de données

Dans phpMyAdmin, onglet **Importer**, choisir le fichier `database/schema.sql` puis cliquer sur **Exécuter**.

Le script crée la base `helpdesk` et les tables `users` et `tickets`.

### 3. Configurer les variables d'environnement

Copier le fichier d'exemple puis l'adapter à votre environnement :

```bash
copy .env.example .env
```

| Variable | Rôle | Valeur avec WampServer |
|---|---|---|
| `DB_HOST` | Adresse du serveur MySQL | `127.0.0.1` |
| `DB_PORT` | Port de MySQL | `3306` |
| `DB_NAME` | Nom de la base | `helpdesk` |
| `DB_USER` | Utilisateur MySQL | `root` |
| `DB_PASSWORD` | Mot de passe MySQL | vide |

Le fichier `.env` contient les identifiants réels : il est exclu de Git (voir `.gitignore`). Seul `.env.example` est publié.

### 4. Créer les utilisateurs de test

```bash
php database/seed.php
```

Le script crée 4 comptes (mots de passe hachés avec `password_hash()`) et 2 tickets de démonstration.

| E-mail | Rôle | Mot de passe |
|---|---|---|
| noah@helpdesk.local | client | MotDePasseTest123! |
| alice@helpdesk.local | client | MotDePasseTest123! |
| benoit@helpdesk.local | technicien | MotDePasseTest123! |
| admin@helpdesk.local | admin | MotDePasseTest123! |

## Lancer l'application

```bash
php -S localhost:8000 -t public
```

Puis ouvrir **http://localhost:8000** dans le navigateur.

## Structure du projet

```
helpdesk/
├── config/
│   └── bootstrap.php                    # Autoloader, gestion des erreurs, session
├── database/
│   ├── schema.sql                       # Création de la base et des tables
│   └── seed.php                         # Utilisateurs et tickets de test
├── public/
│   ├── index.php                        # Liste des tickets et formulaire de création
│   ├── ticket.php                       # Détail d'un ticket
│   ├── create-ticket.php                # Traitement de la création (POST)
│   ├── change-status.php                # Traitement du changement de statut (POST)
│   ├── login.php                        # Formulaire de connexion
│   └── logout.php                       # Déconnexion (POST)
├── src/
│   ├── Contract/NotifiableInterface.php
│   ├── Controllers/
│   │   ├── TicketController.php
│   │   └── AuthController.php
│   ├── Database/Database.php            # Connexion PDO centralisée
│   ├── Entities/                        # Ticket, User, Client, Technician, Admin, Comment
│   ├── Exceptions/
│   │   ├── TicketNotFoundException.php
│   │   └── AccessDeniedException.php
│   ├── Factories/UserFactory.php        # Crée le bon type d'utilisateur selon son rôle
│   ├── Http/
│   │   ├── Request.php                  # Lecture des données reçues, méthode HTTP, redirections
│   │   └── Flash.php                    # Messages affichés après une redirection
│   ├── Repositories/
│   │   ├── TicketRepositoryInterface.php
│   │   ├── TicketRepository.php         # CRUD des tickets dans MySQL
│   │   ├── InMemoryTicketRepository.php # Stockage en mémoire (tests du Jour 3)
│   │   └── UserRepository.php           # Recherche et création des utilisateurs
│   ├── Security/
│   │   ├── Auth.php                     # Session, connexion, protection des pages
│   │   ├── Csrf.php                     # Jeton CSRF
│   │   └── Html.php                     # Échappement des données affichées
│   ├── Services/
│   │   ├── TicketService.php            # Règles métier et droits d'accès
│   │   └── AuthService.php              # Vérification des identifiants
│   ├── examples/                        # Démos des Jours 2 et 3
│   ├── Computer.php
│   ├── EmailValidator.php
│   └── HelpDeskConfig.php
├── templates/
│   ├── layout/                          # En-tête et pied de page communs
│   ├── auth/login.php
│   └── tickets/                         # Liste et détail des tickets
├── tests/
├── .env.example
├── composer.json
└── README.md
```

## Base de données : relations et contraintes

**Table `users`**
- `id` : clé primaire, générée automatiquement (`AUTO_INCREMENT`).
- `email` : contrainte `UNIQUE`. L'e-mail sert d'identifiant de connexion, deux comptes ne peuvent donc pas avoir le même : sinon on ne saurait pas quel compte connecter.
- `password` : contient le **hash** du mot de passe, jamais le mot de passe en clair.
- `role` : valeurs autorisées `client`, `technicien`, `admin`.

**Table `tickets`**
- `id` : clé primaire.
- `priority` : valeurs autorisées `basse`, `normale`, `haute`, `critique`.
- `status` : valeurs autorisées `ouvert`, `en_cours`, `ferme`.
- `user_id` : **clé étrangère** vers `users.id` (contrainte `fk_ticket_user`).
- `created_at` et `updated_at` sont remplies automatiquement par MySQL.

**Relation** : un utilisateur peut avoir plusieurs tickets, un ticket appartient à un seul utilisateur.

La clé étrangère empêche de créer un ticket avec un `user_id` qui n'existe pas : un ticket sans demandeur n'aurait pas de sens, on ne saurait pas à qui répondre. `ON DELETE RESTRICT` empêche aussi de supprimer un utilisateur qui possède encore des tickets.

Les deux tables utilisent le moteur **InnoDB** (nécessaire pour les clés étrangères) et l'encodage **utf8mb4**. Des index accélèrent les recherches par statut, par utilisateur et par date.

## Fonctionnalités réalisées au Jour 4

- **Persistance MySQL** : les tickets et les utilisateurs sont enregistrés en base.
- **Connexion PDO centralisée** : la classe `Database` crée une seule connexion, réutilisée par tous les repositories. Le mode exception est activé et les requêtes préparées sont réelles (`ATTR_EMULATE_PREPARES` à `false`). En cas d'échec, l'utilisateur voit un message générique, le détail technique part dans les logs.
- **CRUD des tickets** : `TicketRepository` propose `findAll()`, `findById()`, `findByUserId()`, `create()`, `update()` et `delete()`. Les lignes SQL sont converties en objets `Ticket`.
- **Règles métier** dans `TicketService` :
  - le titre ne peut pas être vide ;
  - la description doit contenir au moins 10 caractères ;
  - la priorité doit faire partie des valeurs autorisées ;
  - un nouveau ticket reçoit toujours le statut `ouvert` ;
  - un ticket fermé ne peut pas être fermé une seconde fois.
- **Authentification** : connexion par e-mail et mot de passe (`password_verify()`), identifiant de session régénéré après connexion, pages privées protégées, déconnexion qui détruit la session.
- **Sécurité** :
  - toutes les requêtes contenant des données variables sont préparées ;
  - toutes les données affichées sont échappées avec `htmlspecialchars()` ;
  - tous les formulaires contiennent un jeton CSRF vérifié côté serveur ;
  - les actions de modification n'acceptent que la méthode `POST` ;
  - un client ne voit et ne consulte que ses propres tickets ;
  - seuls les techniciens et les administrateurs peuvent modifier le statut d'un ticket ;
  - les erreurs techniques ne sont pas affichées aux utilisateurs.

## Tests disponibles

Les tests du Jour 4 utilisent la base MySQL : la base doit exister et le fichier `.env` doit être configuré. Chaque test crée ses propres données puis les supprime.

```bash
# Jour 4
php tests/database-connection.php
php tests/ticket-crud.php
php tests/ticket-service.php
php tests/authentication.php
php tests/security.php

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
| `database-connection.php` | Connexion réussie et réutilisée ; base ou mot de passe incorrects ; aucun identifiant dans le message d'erreur |
| `ticket-crud.php` | Création, lecture, modification et suppression d'un ticket ; identifiant inexistant |
| `ticket-service.php` | Création valide ; titre vide, description trop courte et priorité inconnue refusés ; ticket présent en base ; changement de statut |
| `authentication.php` | Mot de passe haché ; connexion valide ; e-mail inconnu et mauvais mot de passe refusés |
| `security.php` | Apostrophe dans un titre ; tentative d'injection SQL ; jeton CSRF absent ou incorrect ; échappement HTML ; accès au ticket d'un autre utilisateur ; modification du statut par un client |

### Tests à réaliser dans le navigateur

1. Ouvrir http://localhost:8000/index.php sans être connecté : redirection vers la page de connexion.
2. Se connecter avec un mauvais mot de passe, puis avec un e-mail inconnu : message d'erreur.
3. Se connecter avec `noah@helpdesk.local` : seuls les tickets de Noah sont affichés.
4. Créer un ticket avec un titre contenant `<b>test</b>` : les balises s'affichent comme du texte.
5. Ouvrir `ticket.php?id=` avec l'identifiant d'un ticket d'Alice : accès refusé.
6. Se déconnecter puis revenir sur `index.php` : redirection vers la connexion.
7. Se connecter avec `benoit@helpdesk.local` (technicien) : tous les tickets sont visibles et le statut peut être modifié.

## Lancer les démos

```bash
php src/examples/demo_relations.php
php src/examples/demo_inheritance.php
php src/examples/demo_polymorphism.php
php src/examples/demo_layers.php
```

`demo_layers.php` reprend le scénario du Jour 3 (contrôleur, service et repository en mémoire).

## Fonctionnalités non terminées

- Les questions de recul du Jour 4 ne sont pas encore rédigées.
- Les parties complémentaires et avancées du TP (transactions, pagination, filtres, historique, tests PHPUnit) n'ont pas été réalisées.
- Il n'y a pas encore d'interface pour modifier le titre ou la description d'un ticket, ni pour le supprimer (ces opérations existent dans le repository et le service).

## Choix de conception

- **Valeurs en français** : les statuts et priorités de la base (`ouvert`, `haute`...) correspondent à ceux déjà utilisés par l'entité `Ticket` depuis le Jour 1.
- **Une interface pour deux repositories** : `TicketRepository` (MySQL) et `InMemoryTicketRepository` respectent la même interface. Le service ne sait pas où sont stockées les données, ce qui permet de garder les tests du Jour 3.
- **Identifiant généré par la base** : un ticket est créé sans identifiant (`null`), le repository lui attribue celui généré par MySQL avec `lastInsertId()`.
- **Droits vérifiés dans le service** : masquer un bouton ne suffit pas, chaque action est contrôlée côté serveur.
- **Séparation HTML / PHP** : les pages de `public/` préparent les données, les templates de `templates/` les affichent.
