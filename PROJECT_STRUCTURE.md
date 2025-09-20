# Verger Project Structure

This document provides an overview of the project's architecture and directory structure.

## Directory Structure

### Root Directory
- `.env.example` - Environment variables template
- `.gitignore` - Git ignore configuration
- `artisan` - Laravel command-line tool
- `composer.json` - PHP dependencies
- `package.json` - Node.js dependencies
- `phpunit.xml` - Testing configuration

### App Directory (`app/`)
The core of the application containing all the PHP code.

- `Console/` - Custom Artisan commands
- `Exceptions/` - Exception handling
- `Http/` - Controllers, Middleware, and Request handlers
  - `Controllers/` - Request handlers that return responses
  - `Middleware/` - HTTP filters
- `Models/` - Eloquent models representing database tables
  - `User.php` - User model
  - `Verger.php` - Main application model
  - `Status.php` - Status tracking model
- `Providers/` - Service providers for bootstrapping

### Config Directory (`config/`)
Configuration files for the application and its services.

### Database Directory (`database/`)
Database-related files.

- `factories/` - Model factories for testing
- `migrations/` - Database structure definitions
- `seeders/` - Database seeders for initial data

### Public Directory (`public/`)
Publicly accessible files.

- `assets/` - CSS, JS, and image assets
- `css/` - Compiled CSS
- `js/` - Compiled JavaScript
- `index.php` - Entry point for the application

### Resources Directory (`resources/`)
Raw, uncompiled assets.

- `css/` - CSS source files
- `js/` - JavaScript source files
- `views/` - Blade templates
  - `components/` - Reusable UI components
  - `layouts/` - Page layouts
  - `session/` - Authentication views

### Routes Directory (`routes/`)
Application routes.

- `api.php` - API routes
- `web.php` - Web routes
- `channels.php` - Broadcasting channels

### Storage Directory (`storage/`)
File storage.

- `app/` - Application storage
- `framework/` - Framework storage
- `logs/` - Log files

### Tests Directory (`tests/`)
Application tests.

- `Feature/` - Feature tests
- `Unit/` - Unit tests

## Key Architectural Concepts

### MVC Pattern
The application follows the Model-View-Controller pattern:
- Models (`app/Models/`) - Data and business logic
- Views (`resources/views/`) - User interface
- Controllers (`app/Http/Controllers/`) - Request handling

### Routing
All HTTP requests go through routes defined in the `routes/` directory.

### Authentication
User authentication is handled through Laravel's built-in authentication system.

### Database
The application uses Eloquent ORM for database interactions with migrations for version control.

### Frontend
The frontend uses Blade templates with Soft UI Dashboard components and Bootstrap 5.