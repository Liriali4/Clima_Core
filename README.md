# Weather Forecast System

## Table of Contents

* [Overview](#overview)
* [Technologies](#technologies)
* [🚀 Running the Project Locally](#-running-the-project-locally)
* [🛠️ Phase 1 – Initial Implementation (In Progress)](#️-phase-1--initial-implementation-in-progress)
* [Project Structure](#project-structure)
* [Contribution Guidelines](#contribution-guidelines)

---

## Overview

The **Weather Forecast System** is a full-stack web application designed to provide real-time weather information and personalized user features.

It follows a clean and modular architecture using:

* Angular for the frontend
* Pure PHP for the backend
* MySQL as the relational database

The system is built with a strong focus on **separation of concerns**, **scalability**, and **maintainability**, aligning with professional software engineering practices.

---

## Technologies

* **Frontend:** Angular (modular architecture)
* **Backend:** Pure PHP (no frameworks)
* **Database:** MySQL / MariaDB
* **Communication:** REST API (JSON)
* **Version Control:** Git + GitHub

---

## 🚀 Running the Project Locally

Follow these steps to set up and run the project locally.

### Prerequisites

Make sure you have installed:

* Node.js (v16 or higher recommended)
* Angular CLI

  ```bash
  npm install -g @angular/cli
  ```
* PHP (v7.4 or higher)
* MySQL or MariaDB
* A local server environment (XAMPP, WAMP, or native PHP server)

---

### 1. Clone the Repository

```bash
git clone <your-repository-url>
cd weather-forecast-system
```

---

### 2. Database Setup

1. Start your MySQL server
2. Create the database:

```sql
CREATE DATABASE weather_forecast;
```

3. Import the schema:

```bash
mysql -u root -p weather_forecast < database/schema.sql
```

Alternatively (MySQL Workbench):
- Open the file `database/schema.sql`
- Click "Execute" to run the script

---

### 3. Backend Setup (PHP)

Navigate to backend:

```bash
cd backend
```

Create a `.env` file:

```
DB_HOST=localhost
DB_NAME=weather_forecast
DB_USER=root
DB_PASS=your_password
JWT_SECRET=change_this_secret
```

Start the server:

```bash
php -S localhost:8000
```

Backend will run at:

```
http://localhost:8000
```

Example endpoint:

```
http://localhost:8000/api/auth/login
```

---

### 4. Frontend Setup (Angular)

Navigate to frontend:

```bash
cd frontend
```

Install dependencies:

```bash
npm install
```

Configure API URL:

Edit:

```
src/environments/environment.ts
```

```ts
export const environment = {
  production: false,
  apiBaseUrl: 'http://localhost:8000/api'
};
```

Run Angular:

```bash
ng serve
```

Frontend will run at:

```
http://localhost:4200
```

---

### 5. Notes

* Ensure ports **4200 (Angular)** and **8000 (PHP)** are free
* If using XAMPP:

  * Place backend in `htdocs`
  * Access via `http://localhost/backend`
* Update `environment.prod.ts` for production

---

## 🛠️ Phase 1 – Initial Implementation (In Progress)

This phase focuses on establishing the **foundation of the system architecture**.

---

### Backend

* Structured PHP project using layered architecture:

  * Controllers → handle HTTP requests
  * Services → business logic
  * Models → database access

* Database connection configured in:

  ```
  backend/config/database.php
  ```

* Authentication system (in progress):

  * Register endpoint (planned)
  * Login endpoint (planned)
  * Password hashing using `password_hash`
  * JWT-based authentication prepared

---

### Frontend

* Angular project initialized using Angular CLI
* Modular architecture defined:

```
core/      → global services (auth, interceptors)
shared/    → reusable UI components
features/  → feature modules (auth, weather, dashboard, settings)
```

* Routing configured
* Authentication module scaffolded:

  * Login component
  * Register component

---

### Integration

* HTTP communication prepared using Angular HttpClient
* API base URL centralized in environment config
* CORS handling configured in backend

---

### Current Focus

* Finalizing authentication flow
* Connecting frontend to backend endpoints
* Preparing weather API integration

---

## Project Structure

```
/frontend
  /src/app
    /core
    /shared
    /features
      /auth
      /weather
      /dashboard
      /settings

/backend
  /config
  /controllers
  /middlewares
  /models
  /routes
  /services
  /utils

/database
/docs
```

---

## Contribution Guidelines

* Follow Angular and PHP best practices
* Maintain clear separation of concerns
* Write clean, readable, and modular code
* Commit frequently with meaningful messages
* Keep documentation updated
