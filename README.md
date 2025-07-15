# 🚀 Laravel + Vue Crud




# create laravel project -
docker-compose run --rm composer create-project laravel/laravel .

# create quasar project -
docker-compose run --rm quasar-create npm init quasar


docker-compose run --rm artisan config:cache

docker-compose run --rm artisan migrate


docker-compose run --rm artisan db:seed