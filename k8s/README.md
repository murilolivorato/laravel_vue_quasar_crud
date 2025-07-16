# 🚀 Laravel Vue CRUD - Kubernetes Deployment Guide

This guide will help you deploy the Laravel Vue CRUD application to Linode Kubernetes Engine (LKE).

## 📋 Prerequisites

- Linode Kubernetes cluster running
- `kubectl` configured to connect to your cluster
- GitHub Personal Access Token with `read:packages` permission
- Domain names configured (optional, for production)

## 🔧 Manual Deployment Steps

### 1. Create Namespaces

```bash
kubectl apply -f namespaces.yaml
```

### 2. Create GitHub Container Registry Secret

```bash
# Replace YOUR_GITHUB_TOKEN with your actual token
kubectl create secret docker-registry ghcr-secret \
  --docker-server=ghcr.io \
  --docker-username=murilolivorato \
  --docker-password=YOUR_GITHUB_TOKEN \
  --namespace=production
```

### 3. Deploy Database (PostgreSQL)

```bash
kubectl apply -f postgres-secret.yaml
kubectl apply -f postgres-configmap.yaml
kubectl apply -f postgres-pvc.yaml
kubectl apply -f postgres-deployment.yaml
kubectl apply -f postgres-service.yaml
```

### 4. Deploy Redis

```bash
kubectl apply -f redis-deployment.yaml
kubectl apply -f redis-service.yaml
```

### 5. Deploy Laravel Backend

```bash
kubectl apply -f laravel-storage-pvc.yaml
kubectl apply -f backend-deployment.yaml
kubectl apply -f backend-service.yaml
```

### 6. Deploy Quasar Frontend

```bash
kubectl apply -f frontend-deployment.yaml
kubectl apply -f frontend-service.yaml
```

### 7. Deploy Ingress Controller

```bash
kubectl apply -f ingress-nginx-namespace.yaml
kubectl apply -f ingress-nginx-rbac.yaml
kubectl apply -f ingress-nginx-controller.yaml
```

### 8. Deploy Ingress

```bash
kubectl apply -f ingress.yaml
```

### 9. Deploy HPA (Horizontal Pod Autoscaler)

```bash
kubectl apply -f hpa.yaml
```

## 🔍 Verify Deployment

### Check Pod Status

```bash
kubectl get pods -n production
```

### Check Services

```bash
kubectl get services -n production
```

### Check Ingress

```bash
kubectl get ingress -n production
```

### Check PVCs

```bash
kubectl get pvc -n production
```

## 🌐 Access Your Application

### Get External IP

```bash
kubectl get service -n ingress-nginx
```

Look for the `ingress-nginx-controller` service and note the external IP.

### Update DNS (if using custom domain)

Point your domain to the external IP from the ingress controller.

### Access via IP (temporary)

- Frontend: `http://EXTERNAL_IP`
- Backend API: `http://EXTERNAL_IP/api`

## 🔧 Configuration

### Environment Variables

The backend deployment includes these environment variables:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `DB_CONNECTION=pgsql`
- `DB_HOST=postgres-service`
- `REDIS_HOST=redis-service`
- `CACHE_DRIVER=redis`
- `SESSION_DRIVER=redis`
- `QUEUE_CONNECTION=redis`

### Storage

- Laravel storage uses a 10Gi PVC with `linode-block-storage` storage class
- PostgreSQL uses its own PVC for data persistence

### Scaling

- Backend: 2 replicas with HPA (1-5 pods)
- Frontend: 2 replicas with HPA (1-3 pods)
- PostgreSQL: 1 replica (stateful)
- Redis: 1 replica (stateful)

## 🛠️ Troubleshooting

### Check Pod Logs

```bash
# Backend logs
kubectl logs -f deployment/laravel-backend -n production

# Frontend logs
kubectl logs -f deployment/quasar-frontend -n production
```

### Check Pod Events

```bash
kubectl describe pod <pod-name> -n production
```

### Common Issues

1. **Image Pull Errors**: Ensure GitHub token has correct permissions
2. **Database Connection**: Check if PostgreSQL pod is running
3. **Storage Issues**: Verify PVC is bound
4. **Ingress Issues**: Check if ingress controller is running

## 🗑️ Cleanup

To remove the deployment:

```bash
kubectl delete namespace production
kubectl delete namespace ingress-nginx
```

## 📊 Monitoring

### Resource Usage

```bash
kubectl top pods -n production
kubectl top nodes
```

### HPA Status

```bash
kubectl get hpa -n production
```

## 🔒 Security Notes

- All containers run as non-root users
- Read-only root filesystem for frontend
- Secrets are stored in Kubernetes secrets
- Network policies can be added for additional security

## 📝 Notes

- The application uses PostgreSQL for the database
- Redis is used for caching and sessions
- Laravel storage is persisted using PVC
- Health checks are configured for both frontend and backend
- SSL certificates can be added using cert-manager

---

**Developed by Murilo Livorato**  
**LinkedIn**: [@murilo-livorato-80985a4a](https://www.linkedin.com/in/murilo-livorato-80985a4a/)  
**Medium**: [@murilolivorato](https://medium.com/@murilolivorato) 