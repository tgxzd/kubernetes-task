# Laravel Todo App - Kubernetes Deployment

A simple Laravel 11 application with authentication (Breeze) and todo CRUD functionality, deployed on DigitalOcean Kubernetes.

## Features

- User authentication (register, login, logout)
- Todo CRUD operations (create, read, update, delete)
- PostgreSQL database (Supabase)
- Responsive UI with Laravel Breeze

## Tech Stack

- **Backend:** Laravel 11, PHP 8.2-FPM
- **Frontend:** Vite, Blade
- **Web Server:** Nginx
- **Database:** Supabase PostgreSQL (Session Pooler)
- **Container:** Docker (multi-stage build)
- **Orchestration:** Kubernetes (DigitalOcean)
- **Process Manager:** Supervisor (runs nginx + php-fpm in one container)

## Project Structure

```
.container/
├── Dockerfile              # Multi-stage build (4 stages)
├── docker-compose.yml      # Development (with Redis)
├── docker-compose.prod.yml # Production-like testing
├── supervisord.conf        # Process manager config
├── nginx/
│   └── default.conf        # Nginx configuration
└── php/
    ├── php.ini             # PHP settings
    └── opcache.ini         # OPcache optimization

.k8s/
├── namespace.yaml          # Namespace isolation
├── configmap.yaml          # Non-sensitive env vars
├── secret.yaml             # Sensitive credentials
├── deployment.yaml         # Pods & replica management
└── service.yaml            # LoadBalancer & networking
```

## What We Deployed

### Docker Setup
- **4-stage multi-stage build** for optimized image size
- **Dependencies stage** - Composer dependencies
- **Build stage** - NPM assets & Vite build
- **PHP-FPM stage** - PHP runtime only
- **Production stage** - Nginx + PHP-FPM + Supervisor

### Kubernetes Setup
| Resource | Purpose |
|----------|---------|
| Namespace | `laravel-app` isolation |
| ConfigMap | Environment variables (APP_NAME, DB_HOST, etc.) |
| Secret | DB credentials, APP_KEY |
| Deployment | 2 replicas, rolling updates (zero downtime) |
| Service | LoadBalancer with session affinity |

### Key Configurations
- **Health checks:** Process-based (pgrep for php-fpm & nginx)
- **Session affinity:** ClientIP (3 hour timeout) for filesystem sessions
- **Resource limits:** 128Mi/100m request, 256Mi/250m limit
- **Rolling updates:** maxSurge: 1, maxUnavailable: 0

## Live Application

**URL:** http://178.128.135.98

## Local Development

### Using Docker Compose (Development)

```bash
docker-compose -f .container/docker-compose.yml up
```

Access at: http://localhost:8000

### Using Docker Compose (Production-like)

```bash
docker-compose -f .container/docker-compose.prod.yml up
```

### Without Docker

```bash
cp .env.example .env
composer install
npm install
npm run build
php artisan key:generate
php artisan migrate
php artisan serve
```

## Kubernetes Commands

```bash
# Check deployment status
kubectl get all -n laravel-app

# View logs
kubectl logs -n laravel-app deployment/laravel-app -f

# Describe pod (for troubleshooting)
kubectl describe pod -n laravel-app

# Apply/Update deployment
kubectl apply -f .k8s/

# Scale replicas
kubectl scale deployment/laravel-app --replicas=3 -n laravel-app
```

## What's NOT Implemented Yet

| Feature | Status |
|---------|--------|
| CI/CD Pipeline | ❌ Not setup |
| VPS/Dedicated Server | ❌ Using Kubernetes only |
| Custom Domain Name | ❌ Using LoadBalancer IP |
| HTTPS/SSL | ❌ Not configured |
| Redis for Cache | ❌ Using file cache |
| Monitoring/Metrics | ❌ Not configured |
| Auto-scaling (HPA) | ❌ Fixed 2 replicas |

## Environment Variables

See `.k8s/configmap.yaml` and `.k8s/secret.yaml` for production configuration.

## Database

- **Provider:** Supabase
- **Connection:** Session Pooler (IPv4 compatible)
- **Host:** aws-1-ap-northeast-2.pooler.supabase.com
- **Port:** 5432

## License

MIT
