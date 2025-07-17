alias lk='kubectl --kubeconfig=/home/murilo/.kube/laravel-vue-crud-kubeconfig.yaml'

docker build -t ghcr.io/murilolivorato/laravel-vue-crud/backend:v1.0.0 -f Dockerfile.backend .
docker build -t ghcr.io/murilolivorato/laravel-vue-crud/frontend:v1.0.0 -f Dockerfile.frontend .
docker push ghcr.io/murilolivorato/laravel-vue-crud/frontend:v1.0.0


lk get pods -n production
lk describe pod laravel-backend-55cb66fcd5-gbpfk -n production


lk create secret docker-registry ghcr-secret --docker-server=ghcr.io --docker-username=murilolivorato --docker-password=YOUR_GITHUB_TOKEN --namespace=production


lk rollout restart deployment/quasar-frontend -n production

lk exec -it laravel-backend-78446446c5-zwrl7 -n production -- curl -s http://localhost/api/health


# get the .env
## name of the pod
lk get pods --all-namespaces | grep frontend    
## list files
lk exec -n production quasar-frontend-77ccdd8466-whfcw -- ls -la /

## get axios request
lk exec -n production quasar-frontend-77ccdd8466-whfcw -- grep -o "http://[^\"]*" /usr/share/nginx/html/assets/axios-CxZ5SUMz.js