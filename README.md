# Helpdesk

Application web de gestion des tickets d'assistance informatique, développée en PHP 8 orienté objet.

## Présentation

Les collaborateurs d'une organisation déposent des **tickets** pour signaler un problème informatique et suivent leur avancement. Les **techniciens** consultent toutes les demandes et font évoluer leur statut.

L'application est organisée en couches :

| Couche | Dossier | Rôle |
|---|---|---|
| Entités | `src/Entities/` | Représentent les données et leurs comportements (Ticket, User, Client, Technician, Admin, Comment) |
| Repositories | `src/Repositories/` | Exécutent les requêtes SQL avec PDO |
| Services | `src/Services/` | Appliquent les règles métier et les droits d'accès |
| Contrôleurs | `src/Controllers/` | Reçoivent les actions, appellent les services et préparent la réponse |
| Pages | `public/` | Points d'entrée web : session, jeton CSRF, méthode HTTP |
| Vues | `templates/` | Affichage HTML avec Bootstrap 5 |

```
helpdesk-php-j1/
├── config/bootstrap.php     # Autoloader, gestion des erreurs, session
├── database/
│   ├── schema.sql           # Création de la base et des tables
│   └── seed.php             # Comptes et tickets de démonstration
├── docs/
│   ├── recette-j5.md        # Fiche de recette et anomalies
│   ├── revue-securite-j5.md # Revue de sécurité
│   └── captures/            # Captures d'écran
├── public/                  # Pages accessibles depuis le navigateur
├── src/                     # Code de l'application (namespace App\)
├── templates/               # Vues HTML
├── tests/                   # Scripts de test
├── .env.example             # Configuration d'exemple, sans secret
└── composer.json            # Autoload PSR-4
```

## Fonctionnalités disponibles

| Fonction | État | Détail |
|---|---|---|
| Connexion / déconnexion | Fonctionnel | Par e-mail et mot de passe, session sécurisée |
| Consulter les tickets | Fonctionnel | Un client voit ses tickets, un technicien ou un admin voit tous les tickets |
| Créer un ticket | Fonctionnel | Titre (obligatoire, 180 caractères maximum), description (10 caractères minimum), priorité ; statut initial `Ouvert` |
| Consulter un ticket | Fonctionnel | Détail complet ; accès refusé au ticket d'un autre client |
| Modifier le statut | Fonctionnel | Réservé aux techniciens et aux administrateurs : Ouvert, En cours, Fermé |
| Modifier le titre, la description ou supprimer un ticket | Partiel | Disponible dans le service et le repository, pas dans l'interface |
| Assigner un ticket à un technicien | Non réalisé | |
| Recherche, filtres, pagination | Non réalisé | |

Rôles : **client** (crée et suit ses tickets), **technicien** (consulte tous les tickets et modifie leur statut), **admin** (mêmes droits que le technicien).

## Technologies

- PHP 8 orienté objet, sans framework
- MySQL, accès aux données avec PDO
- Bootstrap 5 (chargé depuis un CDN)
- Composer, uniquement pour l'autoload PSR-4 (aucune dépendance externe)
- Git et GitHub

## Prérequis

- **PHP 8.4 ou supérieur** (testé avec PHP 8.6)
- **MySQL 8 ou supérieur**, ou MariaDB (testé avec MySQL 9.7 de WampServer)
- **Composer**
- Extensions PHP à activer dans le `php.ini` (enlever le `;` devant la ligne) :
  - `pdo_mysql` : connexion à MySQL
  - `mbstring` : calcul de la longueur des textes
  - `openssl` et `zip` : nécessaires à Composer

Vérification :

```bash
php -v
php -r "print_r(PDO::getAvailableDrivers());"
```

Le résultat de la deuxième commande doit contenir `mysql`.

## Installation

```bash
git clone https://github.com/Ku-uri/helpdesk-php-j1.git
cd helpdesk-php-j1
composer dump-autoload
```

`composer dump-autoload` crée le dossier `vendor/`, qui contient l'autoloader. Ce dossier n'est pas versionné.

## Configuration de la base de données

### 1. Créer la base et les tables

Avec **phpMyAdmin** : onglet **Importer**, choisir `database/schema.sql`, puis **Importer**.

Ou en ligne de commande :

```bash
mysql -u root -p < database/schema.sql
```

Le script crée la base `helpdesk` et les tables `users` et `tickets`. Il peut être relancé sans effacer les données existantes.

**Tables :**
- `users` : `id` (clé primaire), `firstname`, `lastname`, `email` (unique), `password` (hash), `role` (`client`, `technicien`, `admin`), `created_at`.
- `tickets` : `id` (clé primaire), `title`, `description`, `priority` (`basse`, `normale`, `haute`, `critique`), `status` (`ouvert`, `en_cours`, `ferme`), `user_id`, `created_at`, `updated_at`.
- `tickets.user_id` est une **clé étrangère** vers `users.id` (`ON DELETE RESTRICT`) : un ticket appartient toujours à un utilisateur existant.

### 2. Configurer la connexion

Copier le fichier d'exemple, puis l'adapter :

```bash
copy .env.example .env
```

(sous Linux ou macOS : `cp .env.example .env`)

| Variable | Rôle | Valeur avec WampServer |
|---|---|---|
| `DB_HOST` | Adresse du serveur MySQL | `127.0.0.1` |
| `DB_PORT` | Port de MySQL | `3306` |
| `DB_NAME` | Nom de la base | `helpdesk` |
| `DB_USER` | Utilisateur MySQL | `root` |
| `DB_PASSWORD` | Mot de passe MySQL | vide |

Le fichier `.env` contient les identifiants réels : il est **exclu du dépôt** par le `.gitignore`. Seul `.env.example`, avec des valeurs fictives, est publié.

Si la connexion échoue, l'application affiche « Connexion à la base de données impossible. », sans révéler d'identifiant.

### 3. Charger les données de démonstration

```bash
php database/seed.php
```

Le script crée 4 comptes et 2 tickets. Il peut être relancé : les comptes déjà présents ne sont pas recréés.

## Lancement

```bash
php -S localhost:8000 -t public
```

Ouvrir ensuite **http://localhost:8000** dans le navigateur. Le serveur intégré de PHP sert au développement et à la démonstration, pas à la production.

## Comptes de démonstration (fictifs uniquement)

| E-mail | Rôle | Mot de passe |
|---|---|---|
| noah@helpdesk.local | client | MotDePasseTest123! |
| alice@helpdesk.local | client | MotDePasseTest123! |
| benoit@helpdesk.local | technicien | MotDePasseTest123! |
| admin@helpdesk.local | admin | MotDePasseTest123! |

Les mots de passe sont stockés hachés en base (`password_hash()`).

## Tests et recette

Les tests qui utilisent MySQL nécessitent une base initialisée et un fichier `.env` configuré. Chaque test crée ses propres données puis les supprime.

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

| Fichier | Ce qu'il vérifie |
|---|---|
| `database-connection.php` | Connexion réussie et réutilisée ; base ou mot de passe incorrects ; aucun identifiant dans les messages |
| `ticket-crud.php` | Création, lecture, modification et suppression d'un ticket en base |
| `ticket-service.php` | Règles de création (titre, description, priorité), aucune donnée invalide enregistrée, changement de statut |
| `authentication.php` | Mot de passe haché, connexion valide, e-mail inconnu, mauvais mot de passe |
| `security.php` | Apostrophes, injection SQL, CSRF, échappement HTML, droits d'accès, statut non prévu |
| `TicketRepositoryTest.php`, `TicketServiceTest.php`, `TicketControllerTest.php` | Les couches avec un stockage en mémoire, sans base de données |

Les tests des jours précédents (`TicketTest.php`, `UserTest.php`, `NotificationTest.php`, `test-*.php`) et les démos de `src/examples/` fonctionnent toujours.

La recette fonctionnelle complète (scénarios, résultats, anomalies corrigées) est dans [`docs/recette-j5.md`](docs/recette-j5.md) et la revue de sécurité dans [`docs/revue-securite-j5.md`](docs/revue-securite-j5.md).

## Limites connues

- L'assignation d'un ticket à un technicien n'est pas développée.
- La modification du titre et de la description, ainsi que la suppression d'un ticket, ne sont pas disponibles dans l'interface.
- Il n'y a pas de recherche, de filtres ni de pagination.
- Le rôle admin a les mêmes droits que le technicien : il n'y a pas de gestion des utilisateurs dans l'interface.
- Le cookie de session n'a pas l'option `Secure` (l'application tourne en HTTP en local).
- Il n'y a pas de limitation du nombre de tentatives de connexion.
- Les erreurs techniques sont journalisées dans le terminal du serveur PHP, sans fichier de journal dédié.

## Auteur et contexte pédagogique

Projet réalisé par **Noah Ruffin**, étudiant en 1re année à l'IPSSI Nice, dans le cadre du module **Développement PHP 8 orienté objet**.

Le projet a été construit en 5 jours, avec une branche Git par jour :

| Jour | Branche | Contenu |
|---|---|---|
| 1 | `j1` | Classes, objets, encapsulation |
| 2 | `j2` | Relations entre objets, héritage, interfaces, polymorphisme |
| 3 | `j3` | Architecture en couches, namespaces, autoload PSR-4 |
| 4 | `j4` | MySQL, PDO, CRUD, authentification et sécurité |
| 5 | `j5` | Recette, corrections, interface, documentation et livraison |

La version livrée se trouve sur la branche `main`, avec le tag `v1.0.1` (le tag `v1.0.0` correspond à la première livraison, avant la correction de l'adresse du dépôt dans le README).
