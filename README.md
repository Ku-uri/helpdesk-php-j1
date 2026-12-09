# Helpdesk - Gestion des tickets

Projet PHP réalisé dans le cadre du TP à l'IPSSI Nice.
Application de gestion de tickets pour un service informatique (Helpdesk).

## Structure du projet

```
helpdesk/
├── src/
│   ├── Entity/
│   │   ├── User.php              # Classe abstraite - utilisateur de base
│   │   ├── Client.php            # Hérite de User - crée des tickets
│   │   ├── Technician.php        # Hérite de User - résout les tickets
│   │   ├── Ticket.php            # Ticket de support (implémente NotifiableInterface)
│   │   ├── Comment.php           # Commentaire sur un ticket (implémente NotifiableInterface)
│   │   ├── Computer.php          # Ordinateur avec DateTimeImmutable
│   │   ├── HelpdeskConfig.php    # Constantes de configuration
│   │   └── EmailValidator.php    # Validation d'email (méthode statique)
│   ├── Contract/
│   │   └── NotifiableInterface.php  # Interface pour les objets notifiables
│   └── examples/
│       ├── demo_relations.php       # Démo des relations entre objets
│       ├── demo_inheritance.php     # Démo de l'héritage (Client, Technician)
│       └── demo_polymorphism.php    # Démo du polymorphisme (NotifiableInterface)
├── tests/
│   ├── test-ticket.php           # Tests de la classe Ticket
│   ├── test-ticket-list.php      # Tests avec tableaux de tickets
│   ├── test-email-validator.php  # Tests de validation d'email
│   ├── test-computer.php         # Tests de la classe Computer
│   ├── test-config.php           # Tests de HelpdeskConfig
│   ├── TicketTest.php            # Tests des relations (User, Ticket, Comment)
│   ├── UserTest.php              # Tests de l'héritage (Client, Technician)
│   └── NotificationTest.php      # Tests des interfaces et du polymorphisme
├── index.php                     # Script principal de démonstration
└── README.md
```


## Lancer les tests

```bash
php tests/test-ticket.php
php tests/test-ticket-list.php
php tests/test-email-validator.php
php tests/test-computer.php
php tests/test-config.php
php tests/TicketTest.php
php tests/UserTest.php
php tests/NotificationTest.php
```

## Lancer les démos

```bash
php src/examples/demo_relations.php
php src/examples/demo_inheritance.php
php src/examples/demo_polymorphism.php
```

## Difficultés rencontrées

- Chemins des require_once : après la réorganisation en src/Entity/, les chemins relatifs avec __DIR__ devaient être adaptés selon l'emplacement du fichier (tests/ vs src/examples/)
- Passage de User en classe abstraite : tous les fichiers qui faisaient new User(...) ont dû être modifiés pour utiliser new Client(...) à la place
- Propriétés héritées : comprendre que Client n'a pas besoin de redéclarer les propriétés de User (elles sont héritées via protected)
- Différence entre abstract et implements : la déclaration abstract va dans la classe parente, l'implémentation concrète dans les classes enfants
- Signature des méthodes d'interface : la méthode implémentée doit avoir exactement le même nom et le même type de retour que dans l'interface

## Choix de conception

- User est une classe abstraite car on ne crée jamais un "utilisateur générique", seulement des Client ou des Technician
- Les propriétés de User sont en protected (et non private) pour être accessibles dans les classes enfants
- NotifiableInterface permet de traiter Ticket et Comment de la même façon grâce au polymorphisme
- Les tests (assert) sont séparés des démos (echo) : les tests vérifient automatiquement, les démos montrent visuellement
- Validation des données dans les setters (trim, vérification de chaîne vide) pour garantir l'intégrité des données

## Prérequis

- PHP 8.6.0 ou supérieur
