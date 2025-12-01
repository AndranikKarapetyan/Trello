# Trello Clone - Laravel

A Trello clone application built with Laravel 11, Docker, and TailwindCSS.

## 🚀 Features

- **Boards**: Create, edit, and delete boards
- **Lists**: Add lists to each board
- **Cards**: Create cards with title, description, color, and due date
- **Drag & Drop**: Move cards between lists with SortableJS
- **Responsive Interface**: Modern design with TailwindCSS

## 📋 Prerequisites

- Docker and Docker Compose
- Git

## 🛠️ Installation

1. **Clone the project** (if applicable)
   ```bash
   cd trello
   ```

2. **Start Docker containers**
   ```bash
   docker-compose up -d
   ```

3. **Run migrations**
   ```bash
   docker-compose exec app php artisan migrate
   ```

4. **Load demo data** (optional)
   ```bash
   docker-compose exec app php artisan db:seed
   ```

5. **Access the application**
   - Application: [http://localhost:8088](http://localhost:8088)
   - PhpMyAdmin: [http://localhost:8081](http://localhost:8081)

## 🏗️ Architecture

### Tech Stack

| Component | Version |
|-----------|---------|
| PHP | 8.2 |
| Laravel | 11.x |
| MySQL | 8.0 |
| Nginx | Alpine |
| TailwindCSS | 3.x (CDN) |
| SortableJS | 1.15 |

### Project Structure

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

### Data Models

- **Board**: Board containing lists
  - name, description, color

- **BoardList**: List belonging to a board
  - board_id, name, position

- **Card**: Card belonging to a list
  - board_list_id, title, description, position, color, due_date

## 🔧 Useful Commands

```bash
# Start containers
docker-compose up -d

# Stop containers
docker-compose down

# View logs
docker-compose logs -f

# Run migrations
docker-compose exec app php artisan migrate

# Reset database
docker-compose exec app php artisan migrate:fresh --seed

# Clear cache
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear

# Access PHP container
docker-compose exec app bash
```

## 🔐 Database Configuration

Default credentials:
- **Host**: db (from containers) / localhost:3308 (from host)
- **Database**: trello
- **Username**: trello_user
- **Password**: trello_password

## 📄 License

MIT License
