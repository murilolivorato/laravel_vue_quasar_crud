# 🚀 Full-Stack Development Made Easy: CRUD with Laravel, Vue, and Quasar

A comprehensive article series that walks you through building a complete CRUD (Create, Read, Update, Delete) application using modern web technologies.

<p align="center">
<img src="https://miro.medium.com/v2/resize:fit:700/1*P1nJCvDtACOpJPcnWGWx1Q.png" alt="Intro" />
</p>


## 📚  Series

This project accompanies a 3-step  series published on Medium:

### Step 1: Setting Up the Development Environment
**[Full-Stack Development Made Easy: CRUD with Laravel, Vue, and Quasar - Step 1: Setting the Environment](https://medium.com/@murilolivorato/full-stack-development-made-easy-crud-with-laravel-vue-and-quasar-step-1-setting-the-06f8dcd9e7e2)**

Learn how to set up your development environment with Docker, including:
- Docker and Docker Compose setup
- Project structure initialization
- Development environment configuration

### Step 2: Creating the Backend API
**[Full-Stack Development Made Easy: CRUD with Laravel, Vue, and Quasar - Step 2: Creating the Backend](https://medium.com/@murilolivorato/full-stack-development-made-easy-crud-with-laravel-vue-and-quasar-step-2-creating-the-backend-fed7cdac46c6)**

Build a robust Laravel backend API with:
- RESTful API endpoints
- Database migrations and models
- Controllers and form validation
- API resources and filtering

### Step 3: Creating the Frontend
**[Full-Stack Development Made Easy: CRUD with Laravel, Vue, and Quasar - Step 3: Creating the Frontend](https://medium.com/@murilolivorato/full-stack-development-made-easy-crud-with-laravel-vue-and-quasar-step-3-creating-the-9fe6dceceb6f)**

Develop a modern Vue.js frontend with:
- Quasar Framework components
- State management with Pinia
- Responsive UI design
- CRUD operations interface

## 🎯 What You'll Build

A complete ticket management system that demonstrates:

- **User Management**: Create, read, update, and delete users
- **Category Management**: Organize tickets by categories
- **Ticket Management**: Full ticket lifecycle with status tracking
- **Modern UI**: Responsive interface built with Quasar Framework
- **RESTful API**: Robust backend built with Laravel

## 🛠 Tech Stack

### Backend
- **Laravel 11** - Modern PHP framework for building APIs
- **PostgreSQL** - Robust relational database
- **Redis** - Fast caching and session storage
- **Docker** - Containerized development environment

### Frontend
- **Vue 3** - Progressive JavaScript framework
- **Quasar Framework** - Vue-based UI framework with Material Design
- **Pinia** - Intuitive state management for Vue
- **Axios** - Promise-based HTTP client

### DevOps
- **Docker Compose** - Multi-container application orchestration
- **Nginx** - High-performance web server
- **PHP 8.3** - Latest PHP version with modern features

## 📁 Project Structure

```
laravel_vue_quasar_crud/
├── backend/                 # Laravel API Backend
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/ # API Controllers
│   │   │   ├── Requests/    # Form Validation
│   │   │   ├── Resources/   # API Response Formatting
│   │   │   └── Filter/      # Query Filtering
│   │   ├── Models/          # Eloquent ORM Models
│   │   ├── Enums/           # PHP Enums
│   │   └── Traits/          # Reusable Code Traits
│   ├── database/
│   │   ├── migrations/      # Database Schema
│   │   ├── seeders/         # Sample Data
│   │   └── factories/       # Test Data Generation
│   └── routes/
│       └── api.php          # API Routes
├── frontend/                # Vue.js + Quasar Frontend
│   └── quasar-project/
│       ├── src/
│       │   ├── components/  # Vue Components
│       │   ├── pages/       # Application Pages
│       │   ├── stores/      # Pinia State Stores
│       │   └── router/      # Vue Router Configuration
│       └── quasar.config.js # Quasar Configuration
├── docker-compose.yaml      # Docker Services
├── dockerfiles/             # Docker Image Definitions
└── README.md               # This file
```

## 🚀 Quick Start

### Prerequisites
- **Docker** and **Docker Compose**
- **Git**
- **Node.js 18+** (for local frontend development)

### 1. Clone the Repository
```bash
git clone <repository-url>
cd laravel_vue_quasar_crud
```

### 2. Start the Development Environment
```bash
# Start all services
docker-compose up -d

# Check service status
docker-compose ps
```

### 3. Setup the Backend
```bash
# Install Laravel dependencies
docker-compose run --rm composer install

# Copy environment file
docker-compose run --rm cp .env.example .env

# Generate application key
docker-compose run --rm php artisan key:generate

# Run database migrations
docker-compose run --rm php artisan migrate

# Seed the database with sample data
docker-compose run --rm php artisan db:seed

# Clear application cache
docker-compose run --rm php artisan config:clear
```

### 4. Setup the Frontend
```bash
# Install frontend dependencies
docker-compose exec frontend npm install

# Start development server
docker-compose exec frontend npm run dev
```

### 5. Access Your Application
- **Frontend**: http://localhost:8080
- **Backend API**: http://localhost/api
- **Database Admin**: http://localhost:8888 (PgAdmin)
- **Email Testing**: http://localhost:8025 (MailHog)

## 🔌 API Endpoints

### Users
- `GET /api/users` - List all users
- `POST /api/users` - Create a new user
- `GET /api/users/{id}` - Get user details
- `PUT /api/users/{id}` - Update user
- `DELETE /api/users/{id}` - Delete user

### Ticket Categories
- `GET /api/ticket-categories` - List all categories
- `POST /api/ticket-categories` - Create a new category
- `GET /api/ticket-categories/{id}` - Get category details
- `PUT /api/ticket-categories/{id}` - Update category
- `DELETE /api/ticket-categories/{id}` - Delete category

### Tickets
- `GET /api/tickets` - List all tickets
- `POST /api/tickets` - Create a new ticket
- `GET /api/tickets/{id}` - Get ticket details
- `PUT /api/tickets/{id}` - Update ticket
- `DELETE /api/tickets/{id}` - Delete ticket

## 📋 Testing the API

### Postman Collection
Import the included Postman collection to test all API endpoints:

1. Open Postman
2. Click "Import" → "File"
3. Select `Laravel_Vue_CRUD_API.postman_collection.json`
4. Set environment variable `base_url` to `http://localhost`

### Example API Calls
```bash
# List all users
curl http://localhost/api/users

# Create a new ticket
curl -X POST http://localhost/api/tickets \
  -H "Content-Type: application/json" \
  -d '{"title":"Test Ticket","description":"Test Description","status":"open"}'
```

## 🛠 Development Commands

### Backend (Laravel)
```bash
# Access PHP container
docker-compose run --rm bash

# Run migrations
docker-compose run --rm php artisan migrate

# Run tests
docker-compose run --rm php artisan test

# Clear cache
docker-compose run --rm php artisan cache:clear
```

### Frontend (Quasar)
```bash
# Access frontend container
docker-compose exec frontend bash

# Development mode
docker-compose exec frontend npm run dev

# Build for production
docker-compose exec frontend npm run build

# Code linting
docker-compose exec frontend npm run lint
```

### Docker
```bash
# View logs
docker-compose logs -f

# Restart services
docker-compose restart

# Stop all services
docker-compose down
```

## 🎨 Key Features

### User Management
- ✅ User registration and authentication
- ✅ Profile management
- ✅ Role-based access control

### Ticket System
- ✅ Create and manage support tickets
- ✅ Status tracking (Open, In Progress, Resolved, Closed)
- ✅ Category organization
- ✅ User assignment

### Modern UI/UX
- ✅ Responsive design for all devices
- ✅ Material Design components
- ✅ Dark/Light theme support
- ✅ Intuitive navigation

### API Features
- ✅ RESTful design principles
- ✅ Comprehensive validation
- ✅ Error handling
- ✅ Query filtering and pagination

## 🧪 Testing

### Backend Testing
```bash
# Run all tests
docker-compose run --rm php artisan test

# Run specific test file
docker-compose run --rm php artisan test --filter=TicketControllerTest
```

### Frontend Testing
```bash
# Run unit tests
docker-compose exec frontend npm run test:unit

# Run e2e tests
docker-compose exec frontend npm run test:e2e
```

## 🚀 Deployment

### Docker Production
```bash
# Build production images
docker-compose -f docker-compose.prod.yml build

# Deploy to production
docker-compose -f docker-compose.prod.yml up -d
```

### Kubernetes (Optional)
Kubernetes manifests are available in the `k8s/` directory for cloud deployment.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📖 Learning Resources

- **[Laravel Documentation](https://laravel.com/docs)** - Official Laravel docs
- **[Vue.js Guide](https://vuejs.org/guide/)** - Vue.js official guide
- **[Quasar Framework](https://quasar.dev/)** - Quasar documentation
- **[Docker Documentation](https://docs.docker.com/)** - Docker guides

## 📞 Support

- **Issues**: [GitHub Issues](../../issues)
- **Medium**: [@murilolivorato](https://medium.com/@murilolivorato)
- **LinkedIn**: [Murilo Livorato](https://www.linkedin.com/in/murilo-livorato-80985a4a/)

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

<div align="center">
  <h3>⭐ Star This Repository ⭐</h3>
  <p>Your support helps us improve and maintain this project!</p>
  <a href="https://github.com/murilolivorato/laravel_docker_enviroment/stargazers">
    <img src="https://img.shields.io/github/stars/murilolivorato/laravel_docker_enviroment?style=social" alt="GitHub Stars">
  </a>
</div>