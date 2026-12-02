# Week 17 – Architecture Decision Record

## ADR-001: System Architecture Selection

**Project:** Automated Appointment Reminder System  
**Date:** November 22, 2026  
**Status:** Accepted

## 1. Context

The project requires a mobile and web-capable application that allows users to manage appointments while a backend handles authentication, appointment records, and reminder scheduling.

## 2. Architecture Alternatives

### Alternative 1: Flutter with Laravel REST API

- Flutter provides the user interface.
- Laravel provides REST API endpoints.
- Sanctum provides token-based authentication.
- SQLite stores application records in the current development setup.
- The application communicates with the backend through HTTP requests.

### Alternative 2: Fully Native Android Application

- Android-specific interface and application logic.
- Native Android networking and database integration.
- Requires separate development for other platforms.

### Alternative 3: Web-Only Application

- Browser-based user interface.
- Centralized backend and database.
- Does not provide the same Flutter mobile application workflow.

## 3. Evaluation

| Criteria | Flutter + Laravel | Native Android | Web-Only |
|---|---|---|---|
| Cross-platform potential | High | Limited | High |
| API separation | Yes | Possible | Yes |
| Mobile workflow | Yes | Yes | Browser-based |
| Reusable backend | Yes | Possible | Yes |
| Project compatibility | High | Moderate | Moderate |

## 4. Final Recommendation

The Flutter and Laravel REST API architecture was selected because it separates the user interface from backend processing, supports authenticated API communication, and provides a foundation for mobile and web workflows.

## 5. Architecture Overview

```text
+-----------------------------+
|       Flutter Client        |
|                             |
| Login / Dashboard           |
| Calendar / Appointments     |
| Reminder Logs / Settings    |
+--------------+--------------+
               |
               | HTTP REST API
               | Bearer Token
               v
+-----------------------------+
|       Laravel Backend       |
|                             |
| Authentication              |
| Appointment Management      |
| Scheduling and Cancellation |
| Access Control              |
| Reminder Processing         |
+--------------+--------------+
               |
               v
+-----------------------------+
|        SQLite Database      |
|                             |
| Users                       |
| Appointments                |
| Reminder Logs               |
+-----------------------------+

Reply **done** when finished.
@'
# Automated Appointment Reminder System

## Project Overview

The Automated Appointment Reminder System is a Flutter-based application with a Laravel REST API backend. It helps users manage appointments and reminder schedules while providing administrators with appointment monitoring and management capabilities.

## Technologies Used

- Flutter and Dart – Frontend application
- Laravel 12 – Backend REST API
- PHP 8.2 – Backend programming language
- SQLite – Development database
- Laravel Sanctum – API token authentication
- Git – Version control

## Main Features

- User registration and login
- Role-based access for administrators and regular users
- Appointment creation
- Appointment calendar
- Appointment rescheduling and cancellation
- Reminder status and delivery logs
- Retry and recovery simulation
- Manual-review workflow
- Administrator appointment monitoring

## System Requirements

- Flutter SDK
- Dart SDK
- PHP 8.2 or compatible version
- Composer
- Android Studio or compatible Flutter development environment
- SQLite

## Backend Setup

1. Open a terminal in the Backend directory.
2. Install PHP dependencies:

   composer install

3. Copy the environment example and configure the database.
4. Generate the application key:

   php artisan key:generate

5. Run migrations:

   php artisan migrate

6. Start the backend server:

   php artisan serve --host=0.0.0.0 --port=8000

Do not commit real credentials, API tokens, or secret environment values.

## Flutter Setup

1. Open the project root directory.
2. Install Flutter dependencies:

   flutter pub get

3. Check the project:

   flutter analyze

4. Run automated tests:

   flutter test

5. Start the application using an available Flutter device.

For Android emulator testing, configure the API base URL to:

http://10.0.2.2:8000/api

For Flutter Web running locally, configure the appropriate localhost API URL.

## API Documentation

The OpenAPI specification is located at:

Week 17/OpenAPI/openapi.yaml

The API uses Bearer token authentication for protected endpoints.

## Testing

Testing activities include:

- Backend feature tests
- Flutter automated tests
- Authentication validation
- Appointment creation and management
- Role-based access checks
- Performance and recovery evaluation
- User Acceptance Testing

Refer to the Week 17 Documentation and Evidence folders for available reports and test records.

## Known Limitations

- Live email and SMS delivery are not yet integrated.
- Settings are demonstration preferences and are not persistently stored.
- Current development configuration uses SQLite and a local backend.
- Production deployment and HTTPS have not been validated.
- Additional manual-review and multi-user access testing is required.

## Maintenance

Refer to:

Week 17/Documentation/Week17_Known_Limitations_and_Maintenance_Plan.md

## Architecture

Refer to:

Week 17/Architecture/ADR-001_Architecture_Decision_Record.md

## Security Notes

- Never commit the `.env` file.
- Never publish passwords or personal access tokens.
- Use secure production environment configuration.
- Restrict administrative operations to authorized administrators.
- Use HTTPS when deployed to production.

## Project Status

Week 17 documentation and evaluation activities are in progress. The system is intended for academic demonstration and further technical evaluation, not yet production deployment.
