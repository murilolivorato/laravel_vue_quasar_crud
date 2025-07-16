docker build -t ghcr.io/murilolivorato/laravel-vue-crud/backend:v1.0.0 -f Dockerfile.backend .
docker build -t ghcr.io/murilolivorato/laravel-vue-crud/frontend:v1.0.0 -f Dockerfile.frontend .
docker push ghcr.io/murilolivorato/laravel-vue-crud/frontend:v1.0.0