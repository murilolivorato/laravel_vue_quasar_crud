# 🚀 Laravel Vue CRUD - Sistema de Gerenciamento de Tickets

Um sistema completo de gerenciamento de tickets desenvolvido com **Laravel** (Backend API) e **Quasar Framework** (Frontend).

## 👨‍💻 Desenvolvedor

**Murilo Livorato**

- **LinkedIn**: [@murilo-livorato-80985a4a](https://www.linkedin.com/in/murilo-livorato-80985a4a/)
- **Medium**: [@murilolivorato](https://medium.com/@murilolivorato)

## 📋 Índice

- [Desenvolvedor](#-desenvolvedor)
- [Visão Geral](#visão-geral)
- [Tecnologias Utilizadas](#tecnologias-utilizadas)
- [Estrutura do Projeto](#estrutura-do-projeto)
- [Pré-requisitos](#pré-requisitos)
- [Instalação e Configuração](#instalação-e-configuração)
- [Uso](#uso)
- [API Endpoints](#api-endpoints)
- [Postman Collection](#-postman-collection)
- [Funcionalidades](#funcionalidades)
- [Desenvolvimento](#desenvolvimento)
- [Contribuição](#contribuição)

## 🎯 Visão Geral

Este projeto é um sistema completo de gerenciamento de tickets que permite:

- **Gerenciar Usuários**: Criar, editar, visualizar e excluir usuários
- **Gerenciar Categorias**: Organizar tickets por categorias
- **Gerenciar Tickets**: Sistema completo de tickets com status e categorização
- **Interface Moderna**: Interface responsiva e intuitiva com Quasar Framework
- **API RESTful**: Backend robusto com Laravel

## 🛠 Tecnologias Utilizadas

### Backend
- **Laravel 11** - Framework PHP
- **PostgreSQL** - Banco de dados
- **Redis** - Cache e sessões
- **Docker** - Containerização
- **Nginx** - Servidor web
- **PHP 8.3** - Linguagem de programação

### Frontend
- **Quasar Framework 2** - Framework Vue.js
- **Vue 3** - Framework JavaScript
- **Pinia** - Gerenciamento de estado
- **Axios** - Cliente HTTP
- **Vite** - Build tool

### DevOps
- **Docker Compose** - Orquestração de containers
- **Kubernetes** - Manifests para deploy (opcional)

## 📁 Estrutura do Projeto

```
laravel_vue_crud/
├── backend/                 # Laravel API
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/ # Controllers da API
│   │   │   ├── Requests/    # Form Requests
│   │   │   ├── Resources/   # API Resources
│   │   │   └── Filter/      # Query Filters
│   │   ├── Models/          # Eloquent Models
│   │   └── Traits/          # Traits reutilizáveis
│   ├── database/
│   │   ├── migrations/      # Migrações do banco
│   │   ├── seeders/         # Seeders
│   │   └── factories/       # Factories
│   └── routes/
│       └── api.php          # Rotas da API
├── frontend/                # Quasar App
│   └── quasar-project/
│       ├── src/
│       │   ├── components/  # Componentes Vue
│       │   ├── pages/       # Páginas da aplicação
│       │   ├── stores/      # Stores Pinia
│       │   └── router/      # Configuração de rotas
│       └── quasar.config.js # Configuração do Quasar
├── docker-compose.yaml      # Configuração Docker
└── README.md               # Este arquivo
```

## ⚙️ Pré-requisitos

- **Docker** e **Docker Compose**
- **Git**
- **Node.js 18+** (para desenvolvimento local do frontend)

## 🚀 Instalação e Configuração

### 1. Clone o Repositório

```bash
git clone <repository-url>
cd laravel_vue_crud
```

### 2. Iniciar os Containers

```bash
# Iniciar todos os serviços
docker-compose up -d

# Verificar status dos containers
docker-compose ps
```

### 3. Configurar o Backend (Laravel)

```bash
# Instalar dependências do Laravel
docker-compose exec php composer install

# Copiar arquivo de ambiente
docker-compose exec php cp .env.example .env

# Gerar chave da aplicação
docker-compose exec php php artisan key:generate

# Executar migrações
docker-compose exec php php artisan migrate

# Executar seeders
docker-compose exec php php artisan db:seed

# Limpar cache
docker-compose exec php php artisan config:clear
docker-compose exec php php artisan route:clear
docker-compose exec php php artisan cache:clear
```

### 4. Configurar o Frontend (Quasar)

```bash
# Instalar dependências do frontend
docker-compose exec frontend npm install

# Instalar dependências adicionais (se necessário)
docker-compose exec frontend npm install pinia @pinia/nuxt axios
```

## 🌐 Uso

### Acessar a Aplicação

- **Frontend**: http://localhost:8080
- **Backend API**: http://localhost/api
- **PgAdmin**: http://localhost:8888
- **MailHog**: http://localhost:8025

### Credenciais do Banco de Dados

- **Host**: localhost
- **Porta**: 5432
- **Database**: laravel_vue_db_app
- **Usuário**: postgres
- **Senha**: postgres

## 🔌 API Endpoints

### Usuários
- `GET /api/users` - Listar usuários
- `POST /api/users` - Criar usuário
- `GET /api/users/{id}` - Visualizar usuário
- `PUT /api/users/{id}` - Atualizar usuário
- `DELETE /api/users/{id}` - Excluir usuário

### Categorias
- `GET /api/ticket-categories` - Listar categorias
- `POST /api/ticket-categories` - Criar categoria
- `GET /api/ticket-categories/{id}` - Visualizar categoria
- `PUT /api/ticket-categories/{id}` - Atualizar categoria
- `DELETE /api/ticket-categories/{id}` - Excluir categoria

### Tickets
- `GET /api/tickets` - Listar tickets
- `POST /api/tickets` - Criar ticket
- `GET /api/tickets/{id}` - Visualizar ticket
- `PUT /api/tickets/{id}` - Atualizar ticket
- `DELETE /api/tickets/{id}` - Excluir ticket

## 📋 Postman Collection

Para facilitar o teste da API, você pode importar a coleção do Postman incluída no projeto:

### Importar no Postman

1. **Abra o Postman**
2. **Clique em "Import"** (canto superior esquerdo)
3. **Escolha a aba "File"**
4. **Clique em "Upload Files"** e selecione o arquivo `Laravel_Vue_CRUD_API.postman_collection.json`
5. **Clique em "Import"**

### Configurar Variáveis

Após importar, configure a variável de ambiente:

1. **Clique no ícone de engrenagem** (⚙️) no canto superior direito
2. **Crie um novo ambiente** chamado "Laravel Vue CRUD"
3. **Adicione a variável**:
   - **Nome**: `base_url`
   - **Valor**: `http://localhost`
4. **Salve o ambiente**

### Estrutura da Coleção

A coleção inclui todas as operações CRUD para:

- **👥 Usuários**: 6 endpoints (listar, filtrar, buscar por ID, criar, atualizar, excluir)
- **📂 Categorias**: 6 endpoints (listar, filtrar, buscar por ID, criar, atualizar, excluir)
- **🎫 Tickets**: 6 endpoints (listar, filtrar, buscar por ID, criar, atualizar, excluir)

### Exemplos de Uso

- **Listar todos os usuários**: `GET {{base_url}}/api/users`
- **Criar um ticket**: `POST {{base_url}}/api/tickets` com body JSON
- **Filtrar tickets**: `GET {{base_url}}/api/tickets?status=open&category_id=1`
- **Atualizar categoria**: `PUT {{base_url}}/api/ticket-categories/1` com body JSON

## ✨ Funcionalidades

### Dashboard
- Visão geral com estatísticas
- Navegação rápida para todas as seções
- Cards informativos

### Gerenciamento de Usuários
- ✅ Listagem com paginação
- ✅ Criação via modal
- ✅ Edição via modal
- ✅ Visualização detalhada
- ✅ Exclusão com confirmação
- ✅ Filtros por nome e email

### Gerenciamento de Categorias
- ✅ Listagem com paginação
- ✅ Criação via modal
- ✅ Edição via modal
- ✅ Visualização detalhada
- ✅ Exclusão com confirmação
- ✅ Filtros por nome

### Gerenciamento de Tickets
- ✅ Listagem com paginação
- ✅ Criação via modal
- ✅ Edição via modal
- ✅ Visualização detalhada
- ✅ Exclusão com confirmação
- ✅ Filtros por título, status e categoria
- ✅ Status com cores diferenciadas
- ✅ Relacionamentos com usuários e categorias

## 🛠 Desenvolvimento

### Comandos Úteis

#### Backend (Laravel)

```bash
# Acessar container PHP
docker-compose exec php bash

# Executar migrações
docker-compose exec php php artisan migrate

# Executar migrações com seed
docker-compose exec php php artisan migrate:fresh --seed

# Limpar cache
docker-compose exec php php artisan cache:clear
docker-compose exec php php artisan config:clear
docker-compose exec php php artisan route:clear

# Executar testes
docker-compose exec php php artisan test

# Ver rotas
docker-compose exec php php artisan route:list --path=api

# Criar controller
docker-compose exec php php artisan make:controller Api/ExampleController

# Criar model
docker-compose exec php php artisan make:model Example -m

# Criar seeder
docker-compose exec php php artisan make:seeder ExampleSeeder
```

#### Frontend (Quasar)

```bash
# Acessar container frontend
docker-compose exec frontend bash

# Instalar dependências
docker-compose exec frontend npm install

# Executar em modo desenvolvimento
docker-compose exec frontend npm run dev

# Build para produção
docker-compose exec frontend npm run build

# Lint do código
docker-compose exec frontend npm run lint

# Formatar código
docker-compose exec frontend npm run format
```

#### Docker

```bash
# Ver logs dos containers
docker-compose logs -f

# Ver logs de um serviço específico
docker-compose logs -f frontend
docker-compose logs -f php

# Reiniciar um serviço
docker-compose restart frontend
docker-compose restart php

# Parar todos os serviços
docker-compose down

# Parar e remover volumes
docker-compose down -v

# Rebuild dos containers
docker-compose build --no-cache
```

### Estrutura de Dados

#### Usuários
- `id` - ID único
- `name` - Nome do usuário
- `email` - Email único
- `password` - Senha criptografada
- `created_at` - Data de criação
- `updated_at` - Data de atualização

#### Categorias
- `id` - ID único
- `name` - Nome da categoria
- `created_by` - ID do usuário criador
- `created_at` - Data de criação
- `updated_at` - Data de atualização

#### Tickets
- `id` - ID único
- `title` - Título do ticket
- `description` - Descrição detalhada
- `status` - Status (open, in_progress, resolved, closed)
- `category_id` - ID da categoria
- `created_by` - ID do usuário criador
- `created_at` - Data de criação
- `updated_at` - Data de atualização

## 🧪 Testes

### Executar Testes do Backend

```bash
# Executar todos os testes
docker-compose exec php php artisan test

# Executar testes específicos
docker-compose exec php php artisan test --filter=TicketControllerTest
```

## 🚀 Deployment

### GitHub Actions (Automatic)

The application is automatically built and pushed to GitHub Container Registry via GitHub Actions:

1. **Push to main branch** - Triggers automatic build and push
2. **Images are available at**:
   - `ghcr.io/murilolivorato/laravel-vue-crud/backend:latest`
   - `ghcr.io/murilolivorato/laravel-vue-crud/frontend:latest`

### Linode Kubernetes Deployment

#### Prerequisites
- Linode Kubernetes cluster running
- `kubectl` configured with your cluster
- GitHub Personal Access Token

#### Quick Start

```bash
# 1. Create namespaces
kubectl apply -f k8s/namespaces.yaml

# 2. Create GitHub Container Registry secret
kubectl create secret docker-registry ghcr-secret \
  --docker-server=ghcr.io \
  --docker-username=murilolivorato \
  --docker-password=YOUR_GITHUB_TOKEN \
  --namespace=production

# 3. Deploy the application
kubectl apply -f k8s/
```

#### Manual Step-by-Step Deployment

For detailed manual deployment instructions, see [k8s/README.md](k8s/README.md).

#### Verify Deployment

```bash
# Check pods status
kubectl get pods -n production

# Check services
kubectl get services -n production

# Check ingress
kubectl get ingress -n production

# Get external IP
kubectl get service -n ingress-nginx
```

```

### Kubernetes (Opcional)

Os manifests do Kubernetes estão disponíveis na pasta `kube-manifests/`:

```bash
# Aplicar manifests
kubectl apply -f kube-manifests/

# Verificar status
kubectl get pods
kubectl get services
```

## 🤝 Contribuição

1. Fork o projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

## 📝 Licença

Este projeto está sob a licença MIT. Veja o arquivo `LICENSE` para mais detalhes.

## 📞 Suporte

Se você encontrar algum problema ou tiver dúvidas:

1. Verifique a seção de [Issues](../../issues)
2. Crie uma nova issue com detalhes do problema
3. Entre em contato com a equipe de desenvolvimento

---

**Desenvolvido com ❤️ usando Laravel e Quasar Framework**
alias lk='kubectl --kubeconfig=/home/murilo/.kube/laravel-vue-crud-kubeconfig.yaml'