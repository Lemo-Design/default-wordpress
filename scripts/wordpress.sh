#!/bin/bash

# WordPress Development Environment Management Script
# Based on the WordPress Development Guide

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Configuration
PROJECT_NAME="wordpress-dev"
COMPOSE_FILE="docker-compose.yml"
BACKUP_DIR="./backups"
DATABASE_NAME="wordpress"

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

print_header() {
    echo -e "${BLUE}================================${NC}"
    echo -e "${BLUE}$1${NC}"
    echo -e "${BLUE}================================${NC}"
}

# Function to check if Docker is running
check_docker() {
    if ! docker info > /dev/null 2>&1; then
        print_error "Docker is not running. Please start Docker Desktop and try again."
        exit 1
    fi
}

# Function to check if docker-compose is available
check_docker_compose() {
    if ! command -v docker-compose > /dev/null 2>&1; then
        print_error "docker-compose is not installed. Please install Docker Compose and try again."
        exit 1
    fi
}

# Function to create necessary directories
create_directories() {
    mkdir -p wp-content/themes
    mkdir -p wp-content/plugins
    mkdir -p wp-content/mu-plugins
    mkdir -p uploads
    mkdir -p database
    mkdir -p backups
}

# Function to start the environment
start() {
    print_header "Starting WordPress Development Environment"
    
    check_docker
    check_docker_compose
    create_directories
    
    print_status "Starting Docker containers..."
    docker-compose -f $COMPOSE_FILE up -d
    
    print_status "Waiting for services to be ready..."
    sleep 10
    
    # Check if WordPress is accessible
    if curl -s http://localhost:8000 > /dev/null 2>&1; then
        print_status "WordPress is running at: http://localhost:8000"
        print_status "phpMyAdmin is running at: http://localhost:8080"
        print_status "MySQL is accessible at: localhost:3306"
        print_status ""
        print_status "Default database credentials:"
        print_status "  Database: $DATABASE_NAME"
        print_status "  Username: wordpress"
        print_status "  Password: wordpress_password"
        print_status "  Root Password: root_password"
    else
        print_warning "WordPress might still be starting up. Please wait a moment and try accessing http://localhost:8000"
    fi
}

# Function to stop the environment
stop() {
    print_header "Stopping WordPress Development Environment"
    
    print_status "Stopping Docker containers..."
    docker-compose -f $COMPOSE_FILE down
    
    print_status "Environment stopped successfully."
}

# Function to restart the environment
restart() {
    print_header "Restarting WordPress Development Environment"
    
    stop
    sleep 2
    start
}

# Function to show logs
logs() {
    print_header "WordPress Development Environment Logs"
    
    if [ -n "$1" ]; then
        docker-compose -f $COMPOSE_FILE logs -f "$1"
    else
        docker-compose -f $COMPOSE_FILE logs -f
    fi
}

# Function to create database backup
backup() {
    print_header "Creating Database Backup"
    
    if [ ! -d "$BACKUP_DIR" ]; then
        mkdir -p "$BACKUP_DIR"
    fi
    
    TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
    BACKUP_FILE="$BACKUP_DIR/wordpress_backup_$TIMESTAMP.sql"
    
    print_status "Creating backup: $BACKUP_FILE"
    
    docker-compose -f $COMPOSE_FILE exec -T mysql mysqldump -u wordpress -pwordpress_password wordpress > "$BACKUP_FILE"
    
    if [ $? -eq 0 ]; then
        print_status "Backup created successfully: $BACKUP_FILE"
    else
        print_error "Backup failed!"
        exit 1
    fi
}

# Function to restore database
restore() {
    if [ -z "$1" ]; then
        print_error "Please specify a backup file to restore."
        print_status "Usage: $0 restore <backup-file.sql>"
        exit 1
    fi
    
    BACKUP_FILE="$1"
    
    if [ ! -f "$BACKUP_FILE" ]; then
        print_error "Backup file not found: $BACKUP_FILE"
        exit 1
    fi
    
    print_header "Restoring Database from Backup"
    print_warning "This will overwrite the current database. Are you sure? (y/N)"
    read -r response
    
    if [[ "$response" =~ ^([yY][eE][sS]|[yY])$ ]]; then
        print_status "Restoring from: $BACKUP_FILE"
        
        docker-compose -f $COMPOSE_FILE exec -T mysql mysql -u wordpress -pwordpress_password wordpress < "$BACKUP_FILE"
        
        if [ $? -eq 0 ]; then
            print_status "Database restored successfully!"
        else
            print_error "Database restore failed!"
            exit 1
        fi
    else
        print_status "Restore cancelled."
    fi
}

# Function to clean everything
clean() {
    print_header "Cleaning WordPress Development Environment"
    print_warning "This will delete ALL data including database, uploads, and custom content."
    print_warning "Are you absolutely sure? (y/N)"
    read -r response
    
    if [[ "$response" =~ ^([yY][eE][sS]|[yY])$ ]]; then
        print_status "Stopping containers..."
        docker-compose -f $COMPOSE_FILE down
        
        print_status "Removing volumes..."
        docker volume rm $(docker volume ls -q | grep wordpress) 2>/dev/null || true
        
        print_status "Removing custom content..."
        rm -rf wp-content/*
        rm -rf uploads/*
        
        print_status "Recreating directories..."
        create_directories
        
        print_status "Environment cleaned successfully!"
        print_status "Run '$0 start' to start fresh."
    else
        print_status "Clean cancelled."
    fi
}

# Function to show status
status() {
    print_header "WordPress Development Environment Status"
    
    if docker-compose -f $COMPOSE_FILE ps | grep -q "Up"; then
        print_status "Environment is running:"
        docker-compose -f $COMPOSE_FILE ps
        
        echo ""
        print_status "Access URLs:"
        print_status "  WordPress: http://localhost:8000"
        print_status "  phpMyAdmin: http://localhost:8080"
    else
        print_status "Environment is not running."
        print_status "Run '$0 start' to start the environment."
    fi
}

# Function to show help
show_help() {
    print_header "WordPress Development Environment Management"
    echo ""
    echo "Usage: $0 <command> [options]"
    echo ""
    echo "Commands:"
    echo "  start     - Start the WordPress development environment"
    echo "  stop      - Stop the WordPress development environment"
    echo "  restart   - Restart the WordPress development environment"
    echo "  status    - Show the status of the environment"
    echo "  logs      - Show logs from all containers"
    echo "  logs <service> - Show logs from a specific service (wordpress, mysql, phpmyadmin)"
    echo "  backup    - Create a database backup"
    echo "  restore <file> - Restore database from backup file"
    echo "  clean     - Clean everything (WARNING: deletes all data)"
    echo "  help      - Show this help message"
    echo ""
    echo "Examples:"
    echo "  $0 start"
    echo "  $0 logs wordpress"
    echo "  $0 backup"
    echo "  $0 restore backups/wordpress_backup_20231201_143022.sql"
    echo ""
}

# Main script logic
case "${1:-help}" in
    start)
        start
        ;;
    stop)
        stop
        ;;
    restart)
        restart
        ;;
    logs)
        logs "$2"
        ;;
    backup)
        backup
        ;;
    restore)
        restore "$2"
        ;;
    clean)
        clean
        ;;
    status)
        status
        ;;
    help|--help|-h)
        show_help
        ;;
    *)
        print_error "Unknown command: $1"
        echo ""
        show_help
        exit 1
        ;;
esac
