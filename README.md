# jeu_du_pendu
# 🎯 Jeu du Pendu

## Description

Le Jeu du Pendu est une application web développée en PHP et MySQL dans le cadre d'un projet de groupe.

L'utilisateur peut créer un compte, se connecter et jouer à différentes parties du pendu avec plusieurs niveaux de difficulté.

## Fonctionnalités

- Inscription et connexion des utilisateurs
- Gestion des sessions
- Choix de la difficulté :
  - Facile
  - Moyen
  - Difficile
- Mot choisi aléatoirement dans une base de données
- Affichage progressif du mot à deviner
- Affichage des lettres déjà proposées
- Système de vies avec cœurs animés
- Possibilité de proposer une lettre
- Possibilité de proposer le mot complet
- Pénalité de 3 vies en cas de mauvaise proposition du mot
- Historique des parties
- Classement des joueurs
- Système de points :
  - Facile : 10 points
  - Moyen : 20 points
  - Difficile : 30 points
- Bonus :
  - À partir de 40 points, le joueur peut révéler une lettre
  - Coût du bonus : 20 points

## Technologies utilisées

- PHP
- MySQL
- HTML5
- CSS3
- GitHub

## Structure du projet

```text
jeu_du_pendu/
│
├── index.php
├── connexion.php
├── inscription.php
├── accueil.php
├── nouvelle_partie.php
├── jeu.php
├── historique.php
├── classement.php
├── regles_du_jeu.php
├── deconnexion.php
│
├── css/
│   ├── style.css
│   └── jeu.css
│
└── images/
```

## Membres du groupe

- Adebola Adedjouma
- Mariam DIARRASSOUBBA
- Ulrich AGUI
- Abdallah DIBOGO

## Objectif

L'objectif du projet est de mettre en pratique la programmation web avec PHP, la gestion des bases de données MySQL, les sessions utilisateur et le travail collaboratif avec GitHub.
