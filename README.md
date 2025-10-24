# PHP MVC Auth (Test Task)

A minimal MVC PHP app implementing **Registration** and **Authentication** (login/logout) per the test task.

## Requirements
- Docker
- Docker Compose

## Setup
1. All needed configuration for application could be found in config/config.php
2. For check functionality please ensure you don't use port 8000 by any other tools and run
```bash
  make up
```
3. Go into your browser and go by address http://localhost:8000

## Features
- MVC structure (lightweight)
- Registration with validation, unique email check
- Password hashing with `password_hash`
- Login with `password_verify`, session, dashboard
- CSRF tokens for POST forms
- Prepared statements (PDO)
- Basic flash messages & Bootstrap UI

## Notes
- Password minimum length: 6
- Phone is optional
- Email must be unique
- On successful registration, you’re redirected to login

## Security
- CSRF protection, XSS-safe output helper `e()`
- Session fixation prevention (`session_regenerate_id`)

## Folder Structure
See project tree under the repository root.
