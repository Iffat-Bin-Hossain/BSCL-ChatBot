# BSCL Chatbot - AI Assistant for Bangladesh Satellite Company Limited

A full-stack AI chatbot application built with Laravel (PHP) backend, React (TypeScript) frontend, and MySQL database. The chatbot provides intelligent responses to frequently asked questions about BSCL's satellite services, packages, and company information.

## 🏗️ Architecture

- **Frontend**: React 19.2 with TypeScript
- **Backend**: Laravel 12.x with PHP 8.3
- **Database**: MySQL 8.0 with phpMyAdmin
- **Containerization**: Docker & Docker Compose
- **AI Logic**: Custom FAQ matching and response system

## 🚀 Quick Start with Docker

### Prerequisites

- Docker Desktop or Docker Engine
- Docker Compose
- Git

### 1. Clone the Repository

```bash
git clone <your-repo-url>
cd "BSCL Chatbot"
```

### 2. Run the Application

Use the provided script to start the entire application:

```bash
# Start the application
./run.sh start

# View logs
./run.sh logs

# Check status
./run.sh status

# Stop the application
./run.sh stop

# Restart the application
./run.sh restart

# Clean up containers and images
./run.sh clean
```

### 3. Access the Application

After running `./run.sh start`, the application will be available at:

- **🤖 Chatbot Interface**: http://localhost:3000
- **🚀 Backend API**: http://localhost:8000
- **🗄️ Database Admin**: http://localhost:8080
- **📊 API Documentation**: http://localhost:8000/api

## 🐳 Docker Services

The application consists of 4 Docker services:

### 1. MySQL Database (`mysql`)
- **Port**: 3306
- **Database**: bscl_chatbot
- **Username**: bscl_user
- **Password**: bscl_password123

### 2. phpMyAdmin (`phpmyadmin`)
- **Port**: 8080
- **Access**: http://localhost:8080

### 3. Laravel Backend (`backend`)
- **Port**: 8000
- **API Endpoints**: http://localhost:8000/api
- **Features**: 
  - FAQ management
  - Chat session handling
  - AI response generation

### 4. React Frontend (`frontend`)
- **Port**: 3000
- **Interface**: Modern, responsive chatbot UI
- **Features**:
  - Real-time chat interface
  - Quick question buttons
  - Message history
  - Typing indicators

## 📁 Project Structure

```
BSCL Chatbot/
├── bscl-chatbot-backend/          # Laravel API backend
│   ├── app/
│   │   ├── Models/                # Eloquent models
│   │   └── Http/Controllers/      # API controllers
│   ├── database/
│   │   ├── migrations/            # Database schema
│   │   └── seeders/               # FAQ data seeder
│   ├── routes/api.php             # API routes
│   └── Dockerfile                 # Backend container config
├── bscl-chatbot-frontend/         # React frontend
│   ├── src/
│   │   ├── components/            # React components
│   │   └── App.tsx               # Main application
│   └── Dockerfile                 # Frontend container config
├── docker-compose.yml             # Multi-service orchestration
└── run.sh                        # Application runner script
```

## 🛠️ Manual Development Setup

If you prefer to run without Docker:

### Backend Setup

```bash
cd bscl-chatbot-backend

# Install dependencies
composer install

# Configure environment
cp .env.example .env
# Edit .env with your database credentials

# Generate application key
php artisan key:generate

# Run migrations and seed FAQ data
php artisan migrate
php artisan db:seed --class=BSCLFAQSeeder

# Start development server
php artisan serve
```

### Frontend Setup

```bash
cd bscl-chatbot-frontend

# Install dependencies
npm install

# Start development server
npm start
```

## 🤖 Chatbot Features

### Intelligent FAQ System
- Pre-loaded with 50+ BSCL-specific FAQs
- Categories include:
  - Satellite Services
  - VSAT Internet Packages
  - Broadcasting Services
  - Coverage Areas
  - Pricing Information
  - Technical Support
  - Contact Information

### Smart Response Generation
- Keyword-based matching
- Contextual responses
- Fallback to general information
- Session management

### Modern UI/UX
- Responsive design
- Real-time messaging
- Typing indicators
- Quick question buttons
- Message timestamps
- Clean, professional interface

## 🔧 Configuration

### Environment Variables

**Backend (.env)**:
```env
APP_NAME="BSCL Chatbot"
DB_CONNECTION=mysql
DB_HOST=mysql  # or localhost for local dev
DB_DATABASE=bscl_chatbot
DB_USERNAME=bscl_user
DB_PASSWORD=bscl_password123
```

**Frontend**:
```env
REACT_APP_API_URL=http://localhost:8000/api
```

### Docker Configuration

The `docker-compose.yml` orchestrates all services with:
- Health checks for database
- Volume persistence for MySQL data
- Network isolation
- Automatic service dependencies

## 📊 API Endpoints

### Chat Endpoints
- `POST /api/chat/send` - Send message and get AI response
- `GET /api/chat/sessions` - Get chat sessions

### FAQ Endpoints  
- `GET /api/faqs` - Get all FAQs
- `GET /api/faqs/search` - Search FAQs by keyword

## 🚨 Troubleshooting

### Common Issues

1. **Port conflicts**: If ports 3000, 8000, 8080, or 3306 are in use, modify the ports in `docker-compose.yml`

2. **Docker not starting**: Ensure Docker Desktop is running and you have sufficient resources

3. **Database connection issues**: Wait for the MySQL container to fully initialize (health check will show healthy)

4. **CORS errors**: The backend is configured to allow all origins for development

### Logs and Debugging

```bash
# View all service logs
./run.sh logs

# View specific service logs
docker-compose logs backend
docker-compose logs frontend
docker-compose logs mysql

# Execute commands in containers
docker-compose exec backend php artisan migrate:status
docker-compose exec mysql mysql -u bscl_user -p bscl_chatbot
```

## 🔄 Updates and Maintenance

### Updating FAQ Data
1. Edit `bscl-chatbot-backend/database/seeders/BSCLFAQSeeder.php`
2. Run: `docker-compose exec backend php artisan db:seed --class=BSCLFAQSeeder`

### Code Changes
- Backend changes: Container will auto-reload with volume mounts
- Frontend changes: Requires rebuild: `./run.sh restart`

## 📝 License

This project is developed for Bangladesh Satellite Company Limited (BSCL).

## 🤝 Support

For technical support or questions about the BSCL Chatbot system:
- Check the logs: `./run.sh logs`
- Review the API at: http://localhost:8000/api
- Access database via phpMyAdmin: http://localhost:8080

---

**Note**: This is a development/demo setup. For production deployment, ensure proper security configurations, environment variables, and SSL certificates.
