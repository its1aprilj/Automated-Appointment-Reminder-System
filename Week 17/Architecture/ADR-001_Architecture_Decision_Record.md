# ADR-001: Architecture Decision Record

**Project:** Automated Appointment Reminder System
**Date:** November 22, 2026
**Status:** Accepted

## 1. Context

The system requires a mobile and web-capable interface for appointment management, supported by a backend API for authentication, appointment processing, and reminder management.

## 2. Alternatives Considered

1. Flutter with Laravel REST API.
2. Native Android application.
3. Web-only application.

## 3. Selected Architecture

Flutter frontend with Laravel REST API backend.

### Technologies
- Flutter and Dart: User interface.
- Laravel 12: Backend API.
- Laravel Sanctum: Token authentication.
- SQLite: Current development database.
- PHP 8.2: Backend runtime.

## 4. Architecture and Data Flow

```text
+----------------------+
|   Flutter Client     |
| Login and Dashboard  |
| Calendar and Logs    |
+----------+-----------+
           |
           | HTTP REST API
           | Bearer Token
           v
+----------------------+
|    Laravel Backend   |
| Authentication       |
| Appointment API      |
| Access Control       |
| Reminder Processing  |
+----------+-----------+
           |
           v
+----------------------+
|   SQLite Database    |
| Users                |
| Appointments         |
| Reminder Logs        |
+----------------------+
## 5. Reason for Selection

The selected architecture separates frontend and backend responsibilities, supports reusable API endpoints, and provides a foundation for future mobile and web deployment.

## 6. Consequences

Advantages:
- Centralized backend processing.
- Reusable API endpoints.
- Role-based access control.
- Easier maintenance and expansion.

Limitations:
- Backend connectivity is required.
- Current database and local server are development configurations.
- Live email and SMS integration remains a future improvement.

## 7. Final Decision

Flutter with Laravel REST API is accepted as the architecture for this academic project. Production deployment will require secure hosting, HTTPS, production database configuration, and notification provider integration.
