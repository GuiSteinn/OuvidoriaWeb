# Docker helper script for OuvidoriaWeb (PowerShell version)

# Function to display help
function Show-Help {
    Write-Host "Usage: .\docker-helper.ps1 [command]"
    Write-Host "Commands:"
    Write-Host "  start       - Start Docker containers"
    Write-Host "  stop        - Stop Docker containers"
    Write-Host "  composer    - Run composer commands (e.g. .\docker-helper.ps1 composer install)"
    Write-Host "  npm         - Run npm commands (e.g. .\docker-helper.ps1 npm run dev)"
    Write-Host "  artisan     - Run Laravel Artisan commands (e.g. .\docker-helper.ps1 artisan migrate)"
    Write-Host "  bash        - Open a bash shell in the app container"
    Write-Host "  mysql       - Connect to MySQL CLI"
    Write-Host "  status      - Show container status"
    Write-Host "  logs        - View container logs"
    Write-Host "  help        - Display this help message"
    Write-Host ""
    Write-Host "Examples:"
    Write-Host "  .\docker-helper.ps1 start"
    Write-Host "  .\docker-helper.ps1 composer install"
    Write-Host "  .\docker-helper.ps1 artisan migrate:fresh --seed"
    Write-Host "  .\docker-helper.ps1 npm run dev"
}

# Check if command is provided
if ($args.Count -eq 0) {
    Show-Help
    exit 0
}

# Process the command
switch ($args[0]) {
    "start" {
        Write-Host "Starting Docker containers..."
        docker-compose up -d
        Write-Host "Done! Your application is available at http://localhost"
    }
    "stop" {
        Write-Host "Stopping Docker containers..."
        docker-compose down
        Write-Host "Containers stopped."
    }
    "composer" {
        $composerArgs = $args[1..$args.Count] -join " "
        Write-Host "Running composer $composerArgs..."
        docker-compose exec app composer $composerArgs
    }
    "npm" {
        $npmArgs = $args[1..$args.Count] -join " "
        Write-Host "Running npm $npmArgs..."
        docker-compose exec node npm $npmArgs
    }
    "artisan" {
        $artisanArgs = $args[1..$args.Count] -join " "
        Write-Host "Running artisan $artisanArgs..."
        docker-compose exec app php artisan $artisanArgs
    }
    "bash" {
        Write-Host "Opening bash shell in app container..."
        docker-compose exec app bash
    }
    "mysql" {
        Write-Host "Connecting to MySQL CLI..."
        docker-compose exec db mysql -u root -proot ouvidoriaweb
    }
    "status" {
        Write-Host "Container status:"
        docker-compose ps
    }
    "logs" {
        if ($args.Count -eq 1) {
            docker-compose logs
        } else {
            $logsArgs = $args[1..$args.Count] -join " "
            docker-compose logs $logsArgs
        }
    }
    "help" {
        Show-Help
    }
    default {
        Write-Host "Unknown command: $($args[0])"
        Show-Help
        exit 1
    }
}