# Setup Guide - Custom CRM for Renovation Projects

This guide will help you set up and run the CRM application locally or in production.

## Table of Contents
- [Prerequisites](#prerequisites)
- [Quick Start with Docker](#quick-start-with-docker)
- [Manual Setup](#manual-setup)
- [Configuration](#configuration)
- [Database Setup](#database-setup)
- [Running the Application](#running-the-application)
- [Testing](#testing)
- [Troubleshooting](#troubleshooting)

---

## Prerequisites

### For Docker Setup (Recommended)
- Docker (20.10+)
- Docker Compose (1.29+)

### For Manual Setup
- PHP 8.2 or higher
- Composer 2.x
- Node.js 18 or higher
- npm or yarn
- PostgreSQL 15+
- Redis (optional, for caching)

---

## Quick Start with Docker

This is the fastest way to get the application running.

### 1. Clone and Configure

```bash
cd /path/to/hamzaoui

# Copy environment files
cp .env.example .env
cp backend/.env.example backend/.env
cp frontend/.env.example frontend/.env.local
```

### 2. Start All Services

```bash
docker-compose up -d
```

This will start:
- PostgreSQL database (port 5432)
- Redis cache (port 6379)
- MinIO storage (port 9000, console 9001)
- Laravel backend (port 8000)
- React frontend (port 3000)
- Nginx reverse proxy (port 80)

### 3. Initialize Backend

```bash
# Generate application key
docker-compose exec backend php artisan key:generate

# Generate JWT secret
docker-compose exec backend php artisan jwt:secret

# Run migrations
docker-compose exec backend php artisan migrate

# Seed database with sample data
docker-compose exec backend php artisan db:seed
```

### 4. Access the Application

- **Frontend**: http://localhost:3000
- **Backend API**: http://localhost:8000/api
- **Via Nginx**: http://localhost
- **MinIO Console**: http://localhost:9001

### Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Administrator | admin@crm.local | password |
| Sales Representative | sales@crm.local | password |
| Confirmer | confirmer@crm.local | password |
| Agent | agent@crm.local | password |

---

## Manual Setup

### Backend Setup

```bash
cd backend

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Configure your database connection in .env
# DB_CONNECTION=pgsql
# DB_HOST=localhost
# DB_PORT=5432
# DB_DATABASE=crm_db
# DB_USERNAME=your_user
# DB_PASSWORD=your_password

# Generate application key
php artisan key:generate

# Generate JWT secret
php artisan jwt:secret

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Start development server
php artisan serve
```

The backend API will be available at http://localhost:8000/api

### Frontend Setup

```bash
cd frontend

# Install Node dependencies
npm install

# Copy environment file
cp .env.example .env.local

# Configure API URL in .env.local
# REACT_APP_API_URL=http://localhost:8000/api

# Start development server
npm start
```

The frontend will be available at http://localhost:3000

---

## Configuration

### Environment Variables

#### Backend (.env)
```env
APP_NAME="CRM Renovation"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=crm_db
DB_USERNAME=crm_user
DB_PASSWORD=secret

JWT_SECRET=...
JWT_TTL=60
JWT_REFRESH_TTL=20160

# File Storage (S3-compatible)
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=minioadmin
AWS_SECRET_ACCESS_KEY=minioadmin
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=crm-files
AWS_ENDPOINT=http://localhost:9000
AWS_USE_PATH_STYLE_ENDPOINT=true
```

#### Frontend (.env.local)
```env
REACT_APP_API_URL=http://localhost:8000/api
REACT_APP_ENV=development
```

---

## Database Setup

### Create Database

```bash
# Connect to PostgreSQL
psql -U postgres

# Create database and user
CREATE DATABASE crm_db;
CREATE USER crm_user WITH ENCRYPTED PASSWORD 'secret';
GRANT ALL PRIVILEGES ON DATABASE crm_db TO crm_user;
```

### Run Migrations

```bash
cd backend
php artisan migrate
```

### Seed Sample Data

```bash
php artisan db:seed
```

This creates:
- 4 roles (Administrator, Sales Representative, Confirmer, Agent)
- Permissions for each role
- 4 default users (one for each role)

---

## Running the Application

### Development Mode

#### With Docker
```bash
docker-compose up
```

#### Manually
```bash
# Terminal 1: Backend
cd backend && php artisan serve

# Terminal 2: Frontend
cd frontend && npm start
```

### Production Mode

#### Build Production Assets
```bash
# Frontend
cd frontend
npm run build

# Backend
cd backend
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### Deploy with Docker
```bash
docker-compose -f docker-compose.prod.yml up -d
```

---

## Testing

### Backend Tests

```bash
cd backend

# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

### Frontend Tests

```bash
cd frontend

# Run tests
npm test

# Run with coverage
npm test -- --coverage

# Run in watch mode
npm test -- --watch
```

---

## Troubleshooting

### Port Already in Use

If ports 3000, 8000, or 5432 are already in use, you can change them in the `.env` file:

```env
FRONTEND_PORT=3001
BACKEND_PORT=8001
DB_PORT=5433
```

### Database Connection Issues

1. Ensure PostgreSQL is running
2. Check database credentials in `.env`
3. Verify the database exists
4. Check firewall settings

### JWT Secret Not Set

```bash
php artisan jwt:secret
```

### Storage Permission Issues

```bash
cd backend
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### Clear Cache

```bash
cd backend
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Docker Issues

```bash
# Stop all containers
docker-compose down

# Remove volumes (WARNING: This deletes data)
docker-compose down -v

# Rebuild containers
docker-compose build --no-cache

# View logs
docker-compose logs -f backend
docker-compose logs -f frontend
```

---

## Next Steps

- Read the [API Documentation](API_DOCUMENTATION.md)
- Review the [Architecture](architecture.md)
- Customize roles and permissions
- Configure external integrations (Google Calendar, DocuSign, etc.)
- Set up email notifications
- Configure backup strategy

---

## Support

For issues or questions:
- Check the troubleshooting section
- Review Docker logs: `docker-compose logs`
- Check Laravel logs: `backend/storage/logs/laravel.log`
- Open an issue in the repository
