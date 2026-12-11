**1. Contexte professionnel :**

Le service informatique d'une entreprise reçoit des demandes (tickets) de collaborateurs. Chaque demande doit être identifiée et contenir suffisamment d'informations pour être traitée.



**2. Objets métier identifiés :**



Ticket — représente une demande d'assistance

Utilisateur (collaborateur) — la personne qui soumet ou traite le ticket



**3. Informations stockées vs actions possibles :**



Informations stockées : identifiant, titre, description, priorité, état, date de création, nom, prénom, e-mail

Actions possibles : créer un ticket, modifier un ticket, afficher un ticket, supprimer un ticket, changer l'état, modifier les infos utilisateur



**4. Propriétés de chaque objet :**



Ticket : identifiant, titre, description, priorité, état, date de création

Utilisateur : identifiant, nom, prénom, e-mail



**5. Au moins trois comportements pour un ticket :**



Afficher le ticket

Modifier le titre

Changer la priorité

Changer l'état (ouvert → en cours → résolu → fermé)

Supprimer le ticket



**6. Tableau récapitulatif :**



+-------------+------------------------------------------------------+-------------------------------------------------------------+

| **Objet**       | **Propriétés possibles**                                 | **Comportements possibles**                                     |

+-------------+------------------------------------------------------+-------------------------------------------------------------+

| *Ticket*      | Identifiant, titre, description, priorité,           | Afficher, modifier le titre, changer la priorité,           |

|             | état, date de création                               | changer l'état, supprimer                                   |

+-------------+------------------------------------------------------+-------------------------------------------------------------+

| *Utilisateur* | Identifiant, nom, prénom, e-mail                     | Afficher les informations, modifier l'e-mail,               |

|             |                                                      | créer un ticket                                             |

+-------------+------------------------------------------------------+-------------------------------------------------------------+

