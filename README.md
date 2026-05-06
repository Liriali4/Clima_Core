# Weather Forecast System

## Table of Contents

- [Overview](#overview)
- [Technologies](#technologies)
- [🚀 Running the Project Locally](#-running-the-project-locally)
- [🛠️ Phase 1 – Initial Implementation (In Progress)](#️-phase-1--initial-implementation-in-progress)
- [Project Structure](#project-structure)
- [Contribution Guidelines](#contribution-guidelines)

## Overview

A full-stack weather forecast application built with Angular frontend and pure PHP backend, featuring user authentication, weather data display, and personalized features.

## Technologies

- **Frontend**: Angular
- **Backend**: Pure PHP
- **Database**: MySQL
- **Communication**: REST API with JSON

## 🚀 Running the Project Locally

Follow these step-by-step instructions to set up and run the Weather Forecast System on your local machine.

### Prerequisites

- **Node.js** (version 14 or higher) and npm (comes with Node.js)
- **PHP** (version 7.4 or higher) with MySQL extension enabled
- **MySQL** (version 5.7 or higher) or MariaDB
- **Angular CLI** (install globally with `npm install -g @angular/cli`)

### Database Setup

1. Install and start MySQL server (e.g., via XAMPP, WAMP, or standalone MySQL).
2. Create a new database named `weather_forecast` (or your preferred name).
3. Run the provided SQL schema:
   ```bash
   mysql -u your_username -p weather_forecast < database/schema.sql
   ```
   Replace `your_username` with your MySQL username.

### Backend Setup (PHP)

1. Navigate to the backend directory:
   ```bash
   cd backend
   ```
2. Create a `.env` file in the `backend/` directory (copy from `.env.example` if available):
   ```
   DB_HOST=localhost
   DB_NAME=weather_forecast
   DB_USER=your_mysql_username
   DB_PASS=your_mysql_password
   JWT_SECRET=your_secret_key_here
   ```
   - Update the database credentials to match your MySQL setup.
   - Generate a secure `JWT_SECRET` for authentication.

3. Start the PHP built-in server on port 8000:
   ```bash
   php -S localhost:8000 -t .
   ```
   - The backend API will be available at `http://localhost:8000`.
   - Alternatively, configure Apache (e.g., via XAMPP) to serve the `backend/` directory.

### Frontend Setup (Angular)

1. Navigate to the frontend directory:
   ```bash
   cd frontend
   ```
2. Install dependencies:
   ```bash
   npm install
   ```
3. Configure the API base URL:
   - Open `frontend/src/environments/environment.ts` and set:
     ```typescript
     export const environment = {
       production: false,
       apiBaseUrl: 'http://localhost:8000/api'
     };
     ```
4. Start the Angular development server:
   ```bash
   ng serve
   ```
   - The frontend will be available at `http://localhost:4200`.

### Accessing the Application

- Open your browser and go to `http://localhost:4200` to access the Angular frontend.
- The backend API endpoints are accessible at `http://localhost:8000/api`, e.g., `http://localhost:8000/api/weather`.

### Notes

- Ensure ports 4200 (Angular) and 8000 (PHP) are not in use.
- If using XAMPP/WAMP, place the `backend/` folder in the `htdocs` directory and access via `http://localhost/backend`.
- For production, update `environment.prod.ts` with the production API URL.

## 🛠️ Phase 1 – Initial Implementation (In Progress)

This section outlines the current state of development for Phase 1, focusing on establishing the foundational architecture.

### Backend

- **Project Setup**: Basic PHP project structure initialized with MVC pattern.
- **Database Connection**: Configuration established in `config/database.php` for MySQL connectivity.
- **User Authentication Endpoints**: Partially implemented in `controllers/AuthController.php` and `services/AuthService.php`, including registration and login routes (JWT-based authentication planned).

### Frontend

- **Angular Project**: Initialized with Angular CLI, core modules set up.
- **Routing and Modules**: Basic routing configured in `app.module.ts`, with feature modules for auth, dashboard, settings, and weather.
- **Authentication Module**: Scaffolded in `app/features/auth/`, including login/register components.

### Integration

- **HTTP Communication**: Basic setup with Angular's HttpClient for API calls, configured in core services.
- **CORS Handling**: Middleware in place for cross-origin requests between frontend and backend.

Development is ongoing, with focus on completing authentication flows and basic weather data retrieval.

## Project Structure

- `frontend/`: Angular application
  - `src/app/`: Main application code
    - `core/`: Core services, interceptors, and modules
    - `features/`: Feature modules (auth, dashboard, weather, settings)
    - `shared/`: Shared components, directives, and pipes
- `backend/`: PHP API server
  - `config/`: Database and configuration files
  - `controllers/`: API endpoint handlers
  - `middlewares/`: Authentication and other middlewares
  - `models/`: Data models
  - `routes/`: API routing definitions
  - `services/`: Business logic services
  - `utils/`: Utility classes (e.g., Response helper)
- `database/`: Database schema and scripts
- `docs/`: Documentation (architecture, roadmap)

## Contribution Guidelines

- Follow Angular and PHP best practices
- Use consistent naming conventions
- Add tests for new features
- Update documentation as needed