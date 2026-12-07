# Bilan Jour 1 - Helpdesk

## Date : 07/12/2026

## Ce qui a été réalisé

### 1. Installation de l'environnement
- Installation de PHP 8.6.0 sur Windows (téléchargement manuel + ajout au PATH système)

### 2. Analyse du besoin
- Identification des objets métier : **Ticket** et **Utilisateur**
- Définition des propriétés de chaque objet
- Définition des comportements (méthodes) de chaque objet

### 3. Création de la classe Ticket (`src/Ticket.php`)
- Propriétés : id, title, description, priority, status
- Constructeur avec validation de l'état et de la priorité
- Méthodes implémentées :
  - `display()` : affiche toutes les informations du ticket
  - `getTicket()` : retourne les informations sous forme de chaîne
  - `getTitle()` : retourne le titre du ticket
  - `changeTitle()` : modifie le titre (refuse les titres vides ou composés uniquement d'espaces via `trim()`)
  - `changePriority()` : modifie la priorité (valeurs autorisées : basse, normale, haute, critique)
  - `changeStatus()` : modifie l'état (valeurs autorisées : ouvert, en_cours, ferme)
  - `close()` : ferme le ticket (met l'état à "ferme")

### 4. Tests (`tests/test-ticket.php`)
- Création de plusieurs tickets avec des données différentes
- Test de l'affichage des tickets
- Test de la modification du titre, de la priorité et de l'état
- Test de la fermeture d'un ticket

### 5. Démonstration (`index.php`)
- Création de 3 tickets selon les données fournies
- Affichage initial, modifications, puis affichage final

## Difficultés rencontrées
- Installation de PHP : `winget` n'a pas fonctionné, installation manuelle nécessaire
- Ajout au PATH : nécessitait les droits administrateur
- Commande `touch` inexistante sur Windows (remplacée par `New-Item`)
- Retours à la ligne : `\n` ne fonctionne pas toujours sur Windows, utilisation de `PHP_EOL`
- Oubli de `$this->` devant les propriétés dans la méthode `display()`
- Confusion entre priorités et états lors des tests

## Compétences acquises
- Installation et configuration de PHP sur Windows
- Programmation orientée objet en PHP (classes, constructeur, méthodes, propriétés)
- Validation des données avec `in_array()` et `trim()`
- Gestion des exceptions avec `InvalidArgumentException`
- Utilisation de PowerShell pour le développement
