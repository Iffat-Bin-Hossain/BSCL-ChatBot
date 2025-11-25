#!/bin/bash

# BSCL Chatbot Project Runner Script
# This script sets up and runs the entire BSCL Chatbot application using Docker

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Function to check if Docker is installed and running
check_docker() {
    print_status "Checking Docker installation..."
    
    if ! command -v docker &> /dev/null; then
        print_error "Docker is not installed. Please install Docker first."
        exit 1
    fi
    
    if ! command -v docker-compose &> /dev/null && ! docker compose version &> /dev/null; then
        print_error "Docker Compose is not installed. Please install Docker Compose first."
        exit 1
    fi
    
    if ! docker info &> /dev/null; then
        print_error "Docker is not running. Please start Docker first."
        exit 1
    fi
    
    print_success "Docker is installed and running"
}

# Function to clean up existing containers
cleanup() {
    print_status "Cleaning up existing containers..."
    
    # Stop and remove existing containers
    docker-compose down --volumes --remove-orphans 2>/dev/null || docker compose down --volumes --remove-orphans 2>/dev/null || true
    
    # Remove unused images
    docker system prune -f 2>/dev/null || true
    
    print_success "Cleanup completed"
}

# Function to build and start containers
start_application() {
    print_status "Building and starting BSCL Chatbot application..."
    
    # Build and start containers
    if command -v docker-compose &> /dev/null; then
        docker-compose up --build -d
    else
        docker compose up --build -d
    fi
    
    print_success "Application containers started successfully!"
}

# Function to show application status
show_status() {
    print_status "Checking application status..."
    
    sleep 10  # Wait for services to start
    
    echo ""
    echo "=================================="
    echo "    BSCL Chatbot Application     "
    echo "=================================="
    echo ""
    
    # Check if containers are running
    if command -v docker-compose &> /dev/null; then
        docker-compose ps
    else
        docker compose ps
    fi
    
    echo ""
    echo "Application URLs:"
    echo "📱 Frontend (React): http://localhost:3000"
    echo "🚀 Backend API (Laravel): http://localhost:8000"
    echo "🗄️  Database Admin (phpMyAdmin): http://localhost:8080"
    echo ""
    echo "Database Connection Details:"
    echo "Host: localhost:3306"
    echo "Database: bscl_chatbot"
    echo "Username: bscl_user"
    echo "Password: bscl_password123"
    echo ""
}

# Function to show logs
show_logs() {
    print_status "Showing application logs (Press Ctrl+C to stop)..."
    
    if command -v docker-compose &> /dev/null; then
        docker-compose logs -f
    else
        docker compose logs -f
    fi
}

# Function to stop application
stop_application() {
    print_status "Stopping BSCL Chatbot application..."
    
    if command -v docker-compose &> /dev/null; then
        docker-compose down
    else
        docker compose down
    fi
    
    print_success "Application stopped successfully!"
}

# Main script logic
case "$1" in
    "start")
        check_docker
        cleanup
        start_application
        show_status
        ;;
    "stop")
        stop_application
        ;;
    "restart")
        check_docker
        stop_application
        cleanup
        start_application
        show_status
        ;;
    "logs")
        show_logs
        ;;
    "status")
        show_status
        ;;
    "clean")
        cleanup
        print_success "Cleanup completed!"
        ;;
    *)
        echo ""
        echo "🤖 BSCL Chatbot Project Runner"
        echo "================================"
        echo ""
        echo "Usage: $0 {start|stop|restart|logs|status|clean}"
        echo ""
        echo "Commands:"
        echo "  start     - Build and start the application"
        echo "  stop      - Stop the application"
        echo "  restart   - Restart the application"
        echo "  logs      - Show application logs"
        echo "  status    - Show application status and URLs"
        echo "  clean     - Clean up Docker containers and images"
        echo ""
        echo "Examples:"
        echo "  $0 start    # Start the application"
        echo "  $0 logs     # View logs"
        echo "  $0 stop     # Stop the application"
        echo ""
        exit 1
        ;;
esac
