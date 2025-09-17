# Inventory Service

A **Laravel 12** microservice for managing game inventory items.
It provides a clean **REST API** for frontend apps, **gRPC** endpoint for internal microservices, **RabbitMQ** publisher for events, and **Prometheus/Health** endpoints for monitoring.
The system is fully **Dockerized**, has **Redis caching**, and includes a robust **test suite**.

---

## Features
- **Item Management API** – Create, list, update, and delete items
- **Caching with Redis** – Speeds up item listing with 120s TTL and automatic invalidation
- **RabbitMQ Publisher** – Publishes events on item creation/removal to `inventory.events`
- **gRPC Endpoint** – Get item by ID through `InventoryService/GetItemById`
- **OpenAPI (Swagger)** – Auto-generated API documentation
- **Health & Metrics** – `/api/health` and `/api/metrics` endpoints for monitoring
- **JSON Logging** – Structured logs ready for ELK/monitoring systems
- **Dockerized Setup** – Full environment: P
HP, Nginx, Postgres, Redis, RabbitMQ, RoadRunner, Swagger UI
- **Makefile Automation** – Easy CLI for setup, deploy, testing
- **Test Suite** – Unit and Feature tests for core logic

---

## Requirements
- **Docker**
- **Docker Compose**
- **Make** (optional but recommended)

---

## How to Use

### Clone the Repository
```bash
git clone git@github.com:your-org/inventory-service.git
cd inventory-service
```

### Using the Makefile (Recommended)
Everything is automated for you:

#### Initial Setup
```bash
make start
```
This will:
* Build and launch Docker containers
* Install PHP dependencies
* Run migrations and seed the database

#### Start Services
```bash
make up
```

#### Stop Services
```bash
make down
```

#### Rebuild Services
```bash
make rebuild
```

#### Run Tests
```bash
make test
```

#### Run Artisan Commands
```bash
make migrate
make seed
```

#### View Logs
```bash
make logs
```

#### RoadRunner (gRPC Worker)
```bash
make rr
```
---
### Without Using Makefile

#### Copy `.env.example` to `.env`

#### Build and start Docker:
```bash
docker compose up -d --build
```

#### Install Composer deps:
```bash
docker compose exec app composer install
```

#### Run migrations:
```bash
docker compose exec app php artisan migrate --seed
```

---
## API Reference
### REST Endpoints

* GET `/api/v1/items`
* POST `/api/v1/items`
```
{ "name": "Sword", "type": "weapon", "rarity": "rare", "quantity": 3 }
```
* PATCH `/api/v1/items/{id}/quantity`
```
{ "quantity": 7 }
```
* DELETE `/api/v1/items/{id}`

### gRPC

* RoadRunner listens on `:9001`
* Proto file: `proto/inventory.proto`
* Example:
```
grpcurl -plaintext -d '{"id":1}' localhost:9001 inventory.InventoryService/GetItemById
```

### RabbitMQ

* Exchange: `inventory.events` (type: topic)
* Routing keys:
  * `inventory.item.added`
  * `inventory.item.removed`

### OpenAPI Docs

* Generate:
```
docker compose exec app php artisan l5-swagger:generate
```
* Swagger UI: http://localhost:8081

### Monitoring

* Healthcheck: GET `/api/health`
* Metrics: GET `/api/metrics` (Prometheus format)
* Docker healthchecks for app, Postgres, Redis, RabbitMQ

### Logging

* All app logs are JSON-formatted (Monolog)
* Ready for ELK stack or any log aggregator

---
### Testing
```bash
make test
# or
docker compose exec app php artisan test
```
* **Unit Tests** – Validate business logic (ItemService, Publisher)
* **Feature Tests** – Validate API endpoints and validation
* **Coverage Reports**
```bash
make test-coverage
make test-coverage-html
```

---
### Accessing the Application
* **REST API:** http://localhost/api/v1/items
* **Swagger UI:** http://localhost:8081
* **RabbitMQ Management UI:** http://localhost:15672 (guest/guest)
* **Prometheus:** http://localhost:9090 (if enabled)
* **Application Logs:** `make logs`

---
###Additional Information

* **Redis** – Used both for caching and for Prometheus metrics adapter
* **gRPC** – Served via RoadRunner (configured in `rr.yaml`)
* **ELK Integration** – JSON logs are compatible; add Filebeat/Logstash to ship logs
* **Extensibility** – Add consumers for RabbitMQ or extend gRPC services easily
