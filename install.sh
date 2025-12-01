#!/bin/bash

echo "🚀 Installation de l'application Trello Laravel..."

docker-compose up -d --build

echo "Attente de MySQL..."
sleep 15

echo "Installation de Laravel..."
docker-compose exec -u root app bash -c "chown -R www:www /var/www"
docker-compose exec app composer create-project laravel/laravel:^11.0 .

echo "Configuration de l'environnement..."
docker-compose exec app bash -c "sed -i 's/DB_HOST=127.0.0.1/DB_HOST=db/g' .env"
docker-compose exec app bash -c "sed -i 's/DB_DATABASE=laravel/DB_DATABASE=trello/g' .env"
docker-compose exec app bash -c "sed -i 's/DB_USERNAME=root/DB_USERNAME=trello_user/g' .env"
docker-compose exec app bash -c "sed -i 's/DB_PASSWORD=/DB_PASSWORD=trello_password/g' .env"

docker-compose exec app php artisan key:generate

echo "Exécution des migrations..."
docker-compose exec app php artisan migrate

echo "Installation terminée!"
echo "Application disponible sur: http://localhost:8080"
echo "PhpMyAdmin disponible sur: http://localhost:8081"
