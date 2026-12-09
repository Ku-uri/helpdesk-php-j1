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
│   ├── TicketTest.php             # Tests des relations (User, Ticket, Comment)
│   ├── UserTest.php              # Tests de l'héritage (Client, Technician)
│   └── NotificationTest.php      # Tests des interfaces et du polymorphisme
├── index.php                     # Script principal de démonstration
└── README.md
```


## Lancer les tests

php tests/test-ticket.php
php tests/test-ticket-list.php
php tests/test-email-validator.php
php tests/TicketTest.php
php tests/UserTest.php
php tests/NotificationTest.php

## Lancer les démos

php src/examples/demo_relations.php
php src/examples/demo_inheritance.php
php src/examples/demo_polymorphism.php

## Prérequis

- PHP 8.6.0 ou supérieur
