# in actors-app/

cp .env.example .env

docker compose build
docker compose up -d

docker compose exec app bash // entra nel container

composer create-project laravel/laravel //non va  messo nel readme ma andra messo qualcosa tipo composer install

cd laravel 
php artisan key:generate

