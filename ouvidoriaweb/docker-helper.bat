@echo off
:: Docker helper script for OuvidoriaWeb (Windows version)

:: Function to display help
:show_help
echo Usage: docker-helper.bat [command]
echo Commands:
echo   start       - Start Docker containers
echo   stop        - Stop Docker containers
echo   composer    - Run composer commands (e.g. docker-helper.bat composer install)
echo   npm         - Run npm commands (e.g. docker-helper.bat npm run dev)
echo   artisan     - Run Laravel Artisan commands (e.g. docker-helper.bat artisan migrate)
echo   bash        - Open a bash shell in the app container
echo   mysql       - Connect to MySQL CLI
echo   status      - Show container status
echo   logs        - View container logs
echo   help        - Display this help message
echo.
echo Examples:
echo   docker-helper.bat start
echo   docker-helper.bat composer install
echo   docker-helper.bat artisan migrate:fresh --seed
echo   docker-helper.bat npm run dev
goto :eof

:: Check if command is provided
if "%1"=="" (
    call :show_help
    exit /b 0
)

:: Process the command
if "%1"=="start" (
    echo Starting Docker containers...
    docker-compose up -d
    echo Done! Your application is available at http://localhost
    exit /b 0
)

if "%1"=="stop" (
    echo Stopping Docker containers...
    docker-compose down
    echo Containers stopped.
    exit /b 0
)

if "%1"=="composer" (
    echo Running composer %2 %3 %4 %5 %6 %7 %8 %9...
    docker-compose exec app composer %2 %3 %4 %5 %6 %7 %8 %9
    exit /b 0
)

if "%1"=="npm" (
    echo Running npm %2 %3 %4 %5 %6 %7 %8 %9...
    docker-compose exec node npm %2 %3 %4 %5 %6 %7 %8 %9
    exit /b 0
)

if "%1"=="artisan" (
    echo Running artisan %2 %3 %4 %5 %6 %7 %8 %9...
    docker-compose exec app php artisan %2 %3 %4 %5 %6 %7 %8 %9
    exit /b 0
)

if "%1"=="bash" (
    echo Opening bash shell in app container...
    docker-compose exec app bash
    exit /b 0
)

if "%1"=="mysql" (
    echo Connecting to MySQL CLI...
    docker-compose exec db mysql -u root -proot ouvidoriaweb
    exit /b 0
)

if "%1"=="status" (
    echo Container status:
    docker-compose ps
    exit /b 0
)

if "%1"=="logs" (
    if "%2"=="" (
        docker-compose logs
    ) else (
        docker-compose logs %2 %3 %4 %5 %6 %7 %8 %9
    )
    exit /b 0
)

if "%1"=="help" (
    call :show_help
    exit /b 0
)

echo Unknown command: %1
call :show_help
exit /b 1