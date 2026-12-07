# Helpdesk - Système de gestion de tickets

Application PHP de gestion de tickets pour un service informatique.

## Description

Ce projet permet de gérer des demandes d'assistance (tickets) soumises par des collaborateurs. Chaque ticket contient un identifiant, un titre, une description, une priorité et un état.

## Structure du projet

```
helpdesk/
├── src/
│   └── Ticket.php        # Classe Ticket
├── tests/
│   └── test-ticket.php   # Tests de la classe Ticket
├── index.php              # Démonstration principale
├── README.md
└── bilan-j1.md
```

## Fonctionnalités

- Créer un ticket avec un identifiant, titre, description, priorité et état
- Afficher les informations d'un ticket
- Modifier le titre d'un ticket (refuse les titres vides)
- Modifier la priorité d'un ticket (valeurs autorisées : basse, normale, haute, critique)
- Modifier l'état d'un ticket (valeurs autorisées : ouvert, en_cours, ferme)
- Fermer un ticket

## Prérequis

- PHP 8.6 ou supérieur

## Utilisation

```bash
php index.php
```

## Auteur

Noah Ruffin - IPSSI Nice
