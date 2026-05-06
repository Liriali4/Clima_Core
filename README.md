# Weather Forecast System

## Overview

A full-stack weather forecast application built with Angular frontend and pure PHP backend, featuring user authentication, weather data display, and personalized features.

## Technologies

- **Frontend**: Angular
- **Backend**: Pure PHP
- **Database**: MySQL
- **Communication**: REST API with JSON

## Setup Instructions

### Prerequisites

- Node.js and npm for Angular
- PHP 7.4+ with MySQL extension
- MySQL database

### Installation

1. Clone the repository
2. Set up the database:
   - Create a MySQL database
   - Run the SQL script in `database/schema.sql`
3. Configure backend:
   - Copy `.env.example` to `.env`
   - Update database credentials
4. Install frontend dependencies:
   - cd frontend
   - npm install
5. Start the backend server (assuming PHP built-in server)
6. Start the frontend:
   - ng serve

## Project Structure

- `frontend/`: Angular application
- `backend/`: PHP API server
- `database/`: Database schema and scripts
- `docs/`: Documentation

## Contribution Guidelines

- Follow Angular and PHP best practices
- Use consistent naming conventions
- Add tests for new features
- Update documentation as needed