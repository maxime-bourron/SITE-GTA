# GTA – Gestion de Tâches Agile

Application web de gestion de projet Agile : sprints, user stories, tâches, ressources et workflow visuel par sprint.

Projet réalisé en BTS SIO (option SLAM) en octobre–novembre 2026.

## Fonctionnalités

- **Sprints** : liste, création, modification et archivage (un sprint n'est jamais supprimé)
- **User stories** : liste, création, modification et suppression (les tâches d'une story supprimée retournent dans le backlog)
- **Tâches** : liste, création, modification et suppression, avec un statut (`Nouveau`, `En cours`, `A tester`, `Terminé`)
- **Affectations** : des tâches à un sprint ou à une user story, et des ressources à une tâche
- **Workflow** : tableau d'un sprint avec une ligne par user story et une colonne par statut ; le statut d'une tâche se change directement depuis le tableau

## Stack technique

- **Symfony 7.4** (architecture MVC)
- **PHP** ≥ 8.2, en version corrigée : 8.2.35, 8.3.36, 8.4.27 ou 8.5.12 au minimum
- **MySQL / MariaDB** avec **PDO** et des requêtes SQL écrites à la main, **sans ORM**
- **Twig** et **AssetMapper** pour l'interface

## Installation

### Prérequis

- PHP avec les extensions `intl`, `pdo_mysql`, `mbstring` et `zip`
- [Composer](https://getcomposer.org/)
- MySQL ou MariaDB (par exemple avec XAMPP)
- Git
- [Symfony CLI](https://symfony.com/download) (recommandé)

### Étapes

1. Cloner le projet et installer les dépendances :

   ```bash
   git clone https://github.com/maxime-bourron/SITE-GTA.git
   cd SITE-GTA
   composer install
   ```

2. Importer la base de données, **dans cet ordre** : `database/script.sql` (crée la base `gta` et ses tables), puis `database/data.sql` (jeu de test).

3. Créer un fichier `.env.local` à la racine du projet avec vos identifiants, par exemple pour XAMPP :

   ```
   DATABASE_URL="mysql://root:@127.0.0.1:3306/gta?charset=utf8mb4"
   ```

4. Lancer le serveur :

   ```bash
   symfony serve
   ```

   ou, sans Symfony CLI :

   ```bash
   php -S 127.0.0.1:8000 -t public
   ```

5. Ouvrir l'URL affichée dans le terminal (en général http://127.0.0.1:8000).

## Structure

```
src/
├── Controller/   # Routes et liaison modèle / vue (Sprint, Task, UserStory)
├── Repository/   # Modèles : toutes les requêtes SQL
└── Service/      # Connexion PDO à la base de données
templates/        # Vues Twig
database/         # Scripts SQL (structure + jeu de test)
```

## Licence

Distribué sous licence MIT : voir le fichier [LICENSE](LICENSE).
