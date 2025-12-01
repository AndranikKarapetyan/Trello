# Trello Clone - Laravel

Une application clone de Trello construite avec Laravel 11, Docker, et TailwindCSS.

## 🚀 Fonctionnalités

- **Boards** : Créer, modifier et supprimer des tableaux
- **Listes** : Ajouter des listes à chaque board
- **Cartes** : Créer des cartes avec titre, description, couleur et date limite
- **Drag & Drop** : Déplacer les cartes entre les listes avec SortableJS
- **Interface responsive** : Design moderne avec TailwindCSS

## 📋 Prérequis

- Docker et Docker Compose
- Git

## 🛠️ Installation

1. **Cloner le projet** (si applicable)
   ```bash
   cd trello
   ```

2. **Démarrer les conteneurs Docker**
   ```bash
   docker-compose up -d
   ```

3. **Exécuter les migrations**
   ```bash
   docker-compose exec app php artisan migrate
   ```

4. **Charger les données de démonstration** (optionnel)
   ```bash
   docker-compose exec app php artisan db:seed
   ```

5. **Accéder à l'application**
   - Application : [http://localhost:8088](http://localhost:8088)
   - PhpMyAdmin : [http://localhost:8081](http://localhost:8081)

## 🏗️ Architecture

### Stack Technique

| Composant | Version |
|-----------|---------|
| PHP | 8.2 |
| Laravel | 11.x |
| MySQL | 8.0 |
| Nginx | Alpine |
| TailwindCSS | 3.x (CDN) |
| SortableJS | 1.15 |

### Structure du Projet

```
trello/
├── docker-compose.yml    # Configuration Docker
├── Dockerfile           # Image PHP-FPM
├── docker/
│   └── nginx/
│       └── conf.d/
│           └── default.conf  # Configuration Nginx
└── src/                 # Application Laravel
    ├── app/
    │   ├── Http/
    │   │   └── Controllers/
    │   │       ├── BoardController.php
    │   │       ├── BoardListController.php
    │   │       └── CardController.php
    │   └── Models/
    │       ├── Board.php
    │       ├── BoardList.php
    │       └── Card.php
    ├── database/
    │   ├── migrations/
    │   └── seeders/
    └── resources/
        └── views/
            ├── layouts/
            │   └── app.blade.php
            └── boards/
                ├── index.blade.php
                ├── show.blade.php
                ├── create.blade.php
                └── edit.blade.php
```

### Modèles de Données

- **Board** : Tableau contenant des listes
  - name, description, color

- **BoardList** : Liste appartenant à un board
  - board_id, name, position

- **Card** : Carte appartenant à une liste
  - board_list_id, title, description, position, color, due_date

## 🔧 Commandes Utiles

```bash
# Démarrer les conteneurs
docker-compose up -d

# Arrêter les conteneurs
docker-compose down

# Voir les logs
docker-compose logs -f

# Exécuter les migrations
docker-compose exec app php artisan migrate

# Réinitialiser la base de données
docker-compose exec app php artisan migrate:fresh --seed

# Vider le cache
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear

# Accéder au conteneur PHP
docker-compose exec app bash
```

## 🔐 Configuration Base de Données

Les credentials par défaut :
- **Host** : db (depuis les conteneurs) / localhost:3308 (depuis l'hôte)
- **Database** : trello
- **Username** : trello_user
- **Password** : trello_password

## 📄 Licence

MIT License
