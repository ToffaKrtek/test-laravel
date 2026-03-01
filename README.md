# Laravel Test Project with Docker

This is a test Laravel project that demonstrates:
- WebSocket connections using Laravel Reverb
- Queue processing with Redis
- File uploads to Storage
- Nginx + PHP-FPM setup

## Prerequisites

- Docker
- Docker Compose

## Setup Instructions

1. Build and start the services:
```bash
docker-compose up -d --build
```

2. Install dependencies and set up the application:
```bash
# Enter the app container
docker exec -it laravel_app bash

# Install composer dependencies
composer install

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate
```

3. Access the application at `http://localhost:8000`

## Current Issue

The application is experiencing a problem where visiting `http://localhost:8000` returns a "File not found" error (404) instead of displaying the Laravel UI. This appears to be related to the configuration between Nginx and PHP-FPM.

## Services

- **Web Application**: Available at `http://localhost:8000`
- **WebSocket Server**: Available at `ws://localhost:8080`
- **MySQL**: Available at `localhost:3306`
- **Redis**: Available at `localhost:6379`
- **MailHog**: Available at `http://localhost:8025`

## Features

### File Upload
- Navigate to the home page
- Use the file upload form to upload files
- Files are stored in `storage/app/public/uploads`

### Queue Processing
- Click the "Process Job in Queue" button
- The job will be dispatched to the Redis queue
- The queue worker will process the job
- WebSocket notifications will appear when the job is completed

### WebSocket Notifications
- Real-time notifications are sent via Laravel Reverb
- The frontend listens to the `job-status` channel
- Status updates are displayed on the page

## Docker Services

- `laravel_app_build`: Builds the application image
- `laravel_app`: PHP-FPM container running the Laravel application
- `laravel_nginx`: Nginx web server
- `laravel_redis`: Redis server for caching and queues
- `laravel_db`: MySQL database
- `laravel_queue`: Laravel queue worker
- `laravel_reverb`: Laravel Reverb WebSocket server
- `laravel_mailhog`: MailHog for email testing