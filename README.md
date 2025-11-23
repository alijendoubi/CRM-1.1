# Custom CRM for Renovation Projects

A comprehensive CRM system designed for companies managing energy renovation projects (heat pumps, exterior insulation, attic insulation).

## 🏗️ Architecture

This project follows a modern, scalable architecture:
- **Backend**: Laravel (REST API)
- **Frontend**: React SPA
- **Database**: PostgreSQL
- **Storage**: S3-compatible object storage
- **Authentication**: JWT-based with RBAC

See [architecture.md](./architecture.md) for detailed technical specifications.

## 🚀 Features

### Core Modules
- **Lead Management**: Creation, import, assignment, and status tracking
- **Technical Sheets**: Project tracking for PAC, ITE, and combles installations
- **Calendar**: Visit scheduling, installation planning, and follow-ups
- **Dashboard**: Real-time statistics and KPIs
- **Document Management**: Upload, storage, and tax document integration
- **User Management**: Role-based access control (Agent, Confirmer, Sales Rep, Admin)

### Integrations
- Google Calendar / Outlook sync
- Email notifications
- Electronic signature (DocuSign/Yousign)
- Tax document providers

## 📁 Project Structure

```
hamzaoui/
├── backend/              # Laravel API
│   ├── app/
│   ├── database/
│   ├── routes/
│   ├── tests/
│   └── ...
├── frontend/             # React SPA
│   ├── src/
│   ├── public/
│   └── ...
├── docker/              # Docker configurations
├── docs/                # Additional documentation
└── docker-compose.yml   # Development environment
```

## 🛠️ Getting Started

### Prerequisites
- Docker & Docker Compose
- Node.js 18+ (for local development)
- PHP 8.2+ (for local development)
- PostgreSQL 15+ (or use Docker)

### Quick Start with Docker

1. **Clone and setup environment**
```bash
cp .env.example .env
# Edit .env with your configuration
```

2. **Start all services**
```bash
docker-compose up -d
```

3. **Initialize backend**
```bash
docker-compose exec backend php artisan migrate --seed
docker-compose exec backend php artisan key:generate
docker-compose exec backend php artisan jwt:secret
```

4. **Access the application**
- Frontend: http://localhost:3000
- Backend API: http://localhost:8000/api
- API Documentation: http://localhost:8000/api/documentation

### Local Development Setup

#### Backend Setup
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
php artisan serve
```

#### Frontend Setup
```bash
cd frontend
npm install
cp .env.example .env.local
npm start
```

## 👥 Default Users

After seeding, you can login with:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@crm.local | password |
| Sales Rep | sales@crm.local | password |
| Confirmer | confirmer@crm.local | password |
| Agent | agent@crm.local | password |

## 🧪 Testing

### Backend Tests
```bash
cd backend
php artisan test
```

### Frontend Tests
```bash
cd frontend
npm test
```

## 📚 API Documentation

API documentation is automatically generated using Swagger/OpenAPI.
Access it at: http://localhost:8000/api/documentation

## 🔒 Security

- JWT authentication with token refresh
- Role-based access control (RBAC)
- Input validation and sanitization
- CORS configuration
- SQL injection protection via ORM
- XSS protection
- CSRF protection
- Encrypted file storage

## 🚢 Deployment

### Production Build

```bash
# Build frontend
cd frontend
npm run build

# Optimize backend
cd backend
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Docker Production

```bash
docker-compose -f docker-compose.prod.yml up -d
```

## 📈 Roadmap

### v1.0 (Current)
- ✅ Lead management
- ✅ Technical sheets
- ✅ Calendar scheduling
- ✅ User & role management
- ✅ Document management
- ✅ Dashboard & statistics

### Future Versions
- Invoicing module
- Stock management
- Customer self-service portal
- Mobile apps (iOS/Android)
- AI-powered lead scoring
- Advanced analytics

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is proprietary software. All rights reserved.

## 📞 Support

For support, email support@yourcompany.com or open an issue in the repository.
