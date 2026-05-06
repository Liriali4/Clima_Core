# Architecture

## Overview

The Weather Forecast System follows a clean architecture approach with clear separation of concerns.

## Frontend Architecture

The Angular application is structured using feature modules:

- **Core Module**: Contains singleton services, interceptors, and authentication logic
- **Shared Module**: Reusable components, directives, and pipes
- **Feature Modules**: Auth, Weather, Dashboard, Settings - each encapsulating related functionality

## Backend Architecture

The PHP backend uses a layered architecture:

- **Routes**: Define API endpoints
- **Controllers**: Handle HTTP requests and responses
- **Services**: Contain business logic
- **Models**: Data access layer for database interactions
- **Middlewares**: Cross-cutting concerns like authentication
- **Utils**: Helper functions

## Data Flow

1. User request → Frontend component
2. HTTP call → Backend route
3. Route → Controller
4. Controller → Service (business logic)
5. Service → Model (data access)
6. Response back through the layers

## Design Decisions

- Pure PHP for backend to maintain simplicity and control
- Modular Angular structure for scalability
- REST API for clear separation between frontend and backend

## Scalability Considerations

- Feature modules allow independent development and deployment
- Service layer abstraction enables easy testing and mocking
- Database relationships support future feature expansion