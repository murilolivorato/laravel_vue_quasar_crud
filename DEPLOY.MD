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


# get backend pod 
kubectl get pods -n production | grep backend

# list backend files
exec -n production laravel-backend-78446446c5-zwrl7 -- ls -la /var/www/html/

# give permition storage in backend -
lk exec -n production laravel-backend-78446446c5-zwrl7 -- chown -R www-data:www-data /var/www/html/storage/


# deploy database fix
lk exec -n production laravel-backend-78446446c5-zwrl7 -- ls -la /var/www/html/database/

# get podtgress config
lk get configmap postgres-config -n production -o yaml

# check files in production
lk exec -n production laravel-backend-78446446c5-zwrl7 -- ls -la /var/www/html   

# create the .env from the .env.example
lk exec -n production laravel-backend-78446446c5-zwrl7 -- cp /var/www/html/.env.example /var/www/html/.env

# see the .env file
lk exec -n production laravel-backend-78446446c5-zwrl7 -- cat /var/www/html/.env

# change the n.env database
lk exec -n production laravel-backend-78446446c5-zwrl7 -- sed -i 's/DB_DATABASE=laravel_vue_db_app/DB_DATABASE=laravel_gke_db/' /var/www/html/.env

# migrate
lk exec -n production laravel-backend-6858888d59-9ljzz -- php /var/www/html/artisan migrate --force

# seed
lk exec -n production laravel-backend-6858888d59-9ljzz -- php /var/www/html/artisan db:seed --class=TicketCategorySeeder --force

# chenaging the connection of .env
lk exec -n production laravel-backend-6858888d59-9ljzz -- cp /var/www/html/.env.example /var/www/html/.env


# .env is desapiring -

# get svc 
lk get services -n production | grep postgres

# rollout
lk rollout restart deployment/laravel-backend -n production

# check the image
 lk describe pod laravel-backend-6d856fdbf-qmf6t -n production | grep Image

# check the image
lk exec -n production laravel-backend-64976bc775-8c2jj -- netstat -tlnp

# check the image
lk exec -n production laravel-backend-64976bc775-8c2jj -- curl -s http://localhost:80/api/health