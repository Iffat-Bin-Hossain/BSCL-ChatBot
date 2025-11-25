#!/bin/bash

# BSCL Chatbot Development Runner
# This script runs the application in development mode without Docker

set -e

# Colors for output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

# Function to start backend
start_backend() {
    print_status "Starting Laravel backend..."
    cd "bscl-chatbot-backend"
    
    # Check if vendor exists
    if [ ! -d "vendor" ]; then
        print_status "Installing backend dependencies..."
        composer install
    fi
    
    # Check if .env exists
    if [ ! -f ".env" ]; then
        print_status "Creating .env file..."
        cp .env.example .env
        php artisan key:generate
    fi
    
    # Run migrations if needed
    print_status "Running database migrations..."
    php artisan migrate --force
    php artisan db:seed --class=BSCLFAQSeeder --force
    
    # Start server
    php artisan serve --host=0.0.0.0 --port=8000 &
    BACKEND_PID=$!
    
    cd ..
    print_success "Backend started on http://localhost:8000"
}

# Function to start frontend
start_frontend() {
    print_status "Starting React frontend..."
    cd "bscl-chatbot-frontend"
    
    # Check if node_modules exists
    if [ ! -d "node_modules" ]; then
        print_status "Installing frontend dependencies..."
        npm install
    fi
    
    # Start server
    PORT=3000 npm start &
    FRONTEND_PID=$!
    
    cd ..
    print_success "Frontend started on http://localhost:3000"
}

# Function to stop processes
cleanup() {
    print_status "Stopping development servers..."
    
    if [ ! -z "$BACKEND_PID" ]; then
        kill $BACKEND_PID 2>/dev/null || true
    fi
    
    if [ ! -z "$FRONTEND_PID" ]; then
        kill $FRONTEND_PID 2>/dev/null || true
    fi
    
    # Kill any remaining processes
    pkill -f "php artisan serve" 2>/dev/null || true
    pkill -f "react-scripts start" 2>/dev/null || true
    
    print_success "Development servers stopped"
    exit 0
}

# Trap to cleanup on script exit
trap cleanup EXIT INT TERM

case "$1" in
    "start")
        print_status "Starting BSCL Chatbot in development mode..."
        start_backend
        sleep 3
        start_frontend
        
        echo ""
        echo "=================================="
        echo "   Development Mode Started      "
        echo "=================================="
        echo ""
        echo "🤖 Frontend: http://localhost:3000"
        echo "🚀 Backend: http://localhost:8000"
        echo ""
        echo "Press Ctrl+C to stop both servers"
        echo ""
        
        # Wait indefinitely
        while true; do
            sleep 1
        done
        ;;
    *)
        echo ""
        echo "🛠️ BSCL Chatbot Development Runner"
        echo "=================================="
        echo ""
        echo "Usage: $0 start"
        echo ""
        echo "This script starts both frontend and backend in development mode"
        echo "Press Ctrl+C to stop both servers"
        echo ""
        exit 1
        ;;
esac
