#!/bin/bash

# Docker helper script for OuvidoriaWeb

# Check for docker-compose command
if ! command -v docker-compose &> /dev/null
then
    echo "docker-compose could not be found, please install it first."
    exit 1
fi

# Function to display help
show_help() {
    echo "Usage: ./docker-helper.sh [command]"
    echo "Commands:"
    echo "  start       - Start Docker containers"
    echo "  stop        - Stop Docker containers"
    echo "  composer    - Run composer commands (e.g. ./docker-helper.sh composer install)"
    echo "  npm         - Run npm commands (e.g. ./docker-helper.sh npm run dev)"
    echo "  artisan     - Run Laravel Artisan commands (e.g. ./docker-helper.sh artisan migrate)"
    echo "  bash        - Open a bash shell in the app container"
    echo "  mysql       - Connect to MySQL CLI"
    echo "  status      - Show container status"
    echo "  logs        - View container logs"
    echo "  help        - Display this help message"
    echo ""
    echo "Examples:"
    echo "  ./docker-helper.sh start"
    echo "  ./docker-helper.sh composer install"
    echo "  ./docker-helper.sh artisan migrate:fresh --seed"
    echo "  ./docker-helper.sh npm run dev"
}

# Check if command is provided
if [ $# -eq 0 ]
then
    show_help
    exit 0
fi

# Process the command
case "$1" in
    start)
        echo "Starting Docker containers..."
        docker-compose up -d
        echo "Done! Your application is available at http://localhost"
        ;;

    stop)
        echo "Stopping Docker containers..."
        docker-compose down
        echo "Containers stopped."
        ;;

    composer)
        shift
        echo "Running composer $@..."
        docker-compose exec app composer "$@"
        ;;

    npm)
        shift
        echo "Running npm $@..."
        docker-compose exec node npm "$@"
        ;;

    artisan)
        shift
        echo "Running artisan $@..."
        docker-compose exec app php artisan "$@"
        ;;

    bash)
        echo "Opening bash shell in app container..."
        docker-compose exec app bash
        ;;

    mysql)
        echo "Connecting to MySQL CLI..."
        docker-compose exec db mysql -u root -proot ouvidoriaweb
        ;;

    status)
        echo "Container status:"
        docker-compose ps
        ;;

    logs)
        shift
        if [ -z "$1" ]; then
            docker-compose logs
        else
            docker-compose logs "$@"
        fi
        ;;

    help)
        show_help
        ;;

    *)
        echo "Unknown command: $1"
        show_help
        exit 1
        ;;
esac

exit 0