# Game Inventory Management System

This project provides a complete solution for managing game inventory items, featuring a **Laravel 12** backend microservice and a **React 19** frontend application. Together, they offer a robust, modern tech stack for seamless inventory management.

## Backend

The backend is a **Laravel 12** microservice designed to handle game inventory items. It offers a clean **REST API** for frontend apps, a **gRPC** endpoint for internal microservices, a **RabbitMQ** publisher for events, and **Prometheus/Health** endpoints for monitoring. The system is fully **Dockerized**, includes **Redis caching**, and features a comprehensive **test suite**.

### Features
- **Item Management API** – Create, list, update, and delete items
- **Caching with Redis** – Speeds up item listing with 120s TTL and automatic invalidation
- **RabbitMQ Publisher** – Publishes events on item creation/removal to `inventory.events`
- **gRPC Endpoint** – Get item by ID through `InventoryService/GetItemById`
- **OpenAPI (Swagger)** – Auto-generated API documentation
- **Health & Metrics** – `/api/health` and `/api/metrics` endpoints for monitoring
- **JSON Logging** – Structured logs ready for ELK/monitoring systems
- **Dockerized Setup** – Full environment: PHP, Nginx, Postgres, Redis, RabbitMQ, RoadRunner, Swagger UI
- **Makefile Automation** – Easy CLI for setup, deploy, testing
- **Test Suite** – Unit and Feature tests for core logic

### Requirements
- **Docker**
- **Docker Compose**
- **Make** (optional but recommended)

### How to Use

#### Using the Makefile (Recommended)
- **Initial Setup**: `make start`
- **Start Services**: `make up`
- **Stop Services**: `make down`
- **Rebuild Services**: `make rebuild`
- **Run Tests**: `make test`
- **Run Artisan Commands**: `make migrate`, `make seed`
- **View Logs**: `make logs`
- **RoadRunner (gRPC Worker)**: `make rr`

#### Without Using Makefile
- Copy `.env.example` to `.env`
- Build and start Docker: `docker compose up -d --build`
- Install Composer deps: `docker compose exec app composer install`
- Run migrations: `docker compose exec app php artisan migrate --seed`

### API Reference
- **REST Endpoints**: 
  - GET `/api/v1/items`
  - POST `/api/v1/items`
  - PATCH `/api/v1/items/{id}/quantity`
  - DELETE `/api/v1/items/{id}`
- **gRPC**: RoadRunner listens on `:9001`
- **RabbitMQ**: Exchange `inventory.events`
- **OpenAPI Docs**: Swagger UI at `http://localhost:8081`
- **Monitoring**: Healthcheck at `/api/health`, Metrics at `/api/metrics`

### Testing
- Run tests: `make test` or `docker compose exec app php artisan test`
- Coverage Reports: `make test-coverage`, `make test-coverage-html`

### Accessing the Application
- **REST API**: http://localhost/api/v1/items
- **Swagger UI**: http://localhost:8081
- **RabbitMQ Management UI**: http://localhost:15672 (guest/guest)
- **Prometheus**: http://localhost:9090 (if enabled)

## Frontend

The frontend is a simple yet robust CRUD application for managing game inventory, built with modern React best practices and a focus on user experience.

### Tech Stack
- **Framework**: React 19
- **Build Tool**: Vite
- **Language**: TypeScript
- **Styling**: Tailwind CSS 4
- **Component Library**: shadcn/ui
- **Icons**: Lucide React
- **Notifications**: Sonner

### Features
- **View All Items**: Displays the complete game inventory in a clean, responsive table.
- **Add New Item**: A dialog form allows users to add a new item.
- **Update Item Quantity**: Users can update the quantity of an existing item.
- **Delete Item**: Users can delete an item from the inventory.
- **Loading States**: Provides feedback during actions.
- **User-Friendly Notifications**: Clear feedback via toast notifications.

### Prerequisites
- Node.js (v20.19.x or later)
- npm or yarn
- Git

### Getting Started

1. **Install Dependencies**: `npm install`
2. **Set Up Environment Variables**: Create a `.env` file with `VITE_API_BASE_URL=WRITE-BACKEND-ENDPOINT`
3. **Run the Development Server**: `npm run dev`

### Available Scripts
- **npm run dev**: Starts the development server with Hot Module Replacement.
- **npm run build**: Compiles the TypeScript and React code for production.
- **npm run lint**: Lints the code to find and fix potential errors.
- **npm run preview**: Starts a local server to preview the production build.
