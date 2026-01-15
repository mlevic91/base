# Vue 3 + Laravel + MySQL Docker App

This project sets up a full-stack application with Vue 3 frontend, Laravel backend, and MySQL database, all running in Docker containers.

## Prerequisites

- Docker
- Docker Compose

## Setup

1. Clone or copy the project files.

2. Navigate to the project root directory.

3. Run the following command to start the services:

   ```bash
   docker-compose up --build
   ```

4. The application will be available at:
   - Frontend: http://localhost:3000
   - Backend: http://localhost:8000
   - Database: localhost:3306 (accessible via DBeaver or any MySQL client)

## Services

- **frontend**: Vue 3 application served by Nginx
- **app**: Laravel backend running on PHP-FPM
- **webserver**: Nginx proxy for Laravel
- **db**: MySQL 8.0 database

## Database Configuration

- Host: db
- Database: laravel
- Username: laravel
- Password: password
- Root Password: rootpassword

## Development

To run in detached mode:

```bash
docker-compose up -d
```

To stop the services:

```bash
docker-compose down
```

To rebuild after changes:

```bash
docker-compose up --build
```

## Notes

- The Laravel application key needs to be generated after first run.
- Database migrations can be run inside the app container.
- Frontend is built for production; for development, modify the Dockerfile accordingly.