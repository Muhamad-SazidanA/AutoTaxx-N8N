@echo off
echo 🚀 Setting up View N8N Integration Project...

REM Copy environment file
if not exist .env (
    echo 📝 Creating .env file...
    copy .env.example .env
)

REM Build and start containers
echo 🐳 Building Docker containers...
docker-compose build

echo 🐳 Starting Docker containers...
docker-compose up -d

REM Wait for database to be ready
echo ⏳ Waiting for database to be ready...
timeout /t 15 /nobreak

REM Install composer dependencies
echo 📦 Installing Composer dependencies...
docker-compose exec app composer install

REM Generate application key
echo 🔑 Generating application key...
docker-compose exec app php artisan key:generate

REM Run migrations
echo 📊 Running database migrations...
docker-compose exec app php artisan migrate --force

REM Install npm dependencies
echo 📦 Installing NPM dependencies...
docker-compose exec app npm install

REM Build assets
echo 🎨 Building frontend assets...
docker-compose exec app npm run build

REM Set permissions
echo 🔐 Setting permissions...
docker-compose exec app chmod -R 777 storage bootstrap/cache

echo.
echo ✅ Setup completed successfully!
echo.
echo 📌 Access your application at: http://localhost:8080
echo 📌 PhpMyAdmin at: http://localhost:8081
echo 📌 N8N should be running at: http://localhost:5678
echo.
echo To stop the containers, run: docker-compose down
pause
