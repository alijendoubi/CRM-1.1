# Installation Without Docker

Since Docker is not installed on your system, here's how to run the project:

## Current Status

✅ **Frontend**: Installed and ready to run
❌ **Backend**: Requires PHP, Composer, and PostgreSQL

## Option 1: Install Required Software (Recommended)

### 1. Install Docker Desktop (Easiest)
Download and install Docker Desktop for Mac from:
https://www.docker.com/products/docker-desktop/

After installation, run:
```bash
cd /Users/alijendoubi/desktop/coding/hamzaoui
docker-compose up -d
docker-compose exec backend php artisan key:generate
docker-compose exec backend php artisan jwt:secret
docker-compose exec backend php artisan migrate --seed
```

### 2. Install PHP, PostgreSQL, and Composer Manually

#### Install Homebrew (if not installed)
```bash
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
```

#### Install PHP 8.2+
```bash
brew install php@8.2
brew link php@8.2
```

#### Install Composer
```bash
brew install composer
```

#### Install PostgreSQL
```bash
brew install postgresql@15
brew services start postgresql@15
```

#### Setup Database
```bash
psql postgres
CREATE DATABASE crm_db;
CREATE USER crm_user WITH ENCRYPTED PASSWORD 'secret';
GRANT ALL PRIVILEGES ON DATABASE crm_db TO crm_user;
\q
```

#### Install Backend Dependencies
```bash
cd /Users/alijendoubi/desktop/coding/hamzaoui/backend
composer install
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
```

## Option 2: Run Frontend Only (Demo Mode)

The frontend can run in demo mode without the backend, but API calls will fail.

### Start Frontend
```bash
cd /Users/alijendoubi/desktop/coding/hamzaoui/frontend
npm start
```

This will open http://localhost:3000 in your browser.

**Note**: You won't be able to login without the backend running.

## Option 3: Use Mock Backend (For Development)

You can modify the frontend to use mock data instead of real API calls.

### Create Mock Service
Edit `frontend/src/services/api.js` to return mock data instead of making real API calls.

## Current State

✅ Frontend dependencies installed (1536 packages)
✅ Environment files configured
✅ Project structure complete

## Recommended Next Step

**Install Docker Desktop** - This is the easiest way to run the full application with all services (PostgreSQL, Redis, MinIO, Backend, Frontend) in one command.

After installing Docker:
1. Restart your terminal
2. Run: `docker-compose up -d`
3. Initialize: `docker-compose exec backend php artisan migrate --seed`
4. Access: http://localhost:3000

## Support

- Docker Desktop: https://www.docker.com/products/docker-desktop/
- Homebrew: https://brew.sh/
- PostgreSQL: https://www.postgresql.org/download/macosx/
