# FlexiTicket - Twig (PHP) Implementation

A robust ticket management web application built with PHP and Twig templating engine.

## Features

- **Landing Page**: Welcome page with wave background and call-to-action
- **Authentication**: Login/Signup with form validation
- **Dashboard**: Summary statistics and quick navigation
- **Ticket Management**: Full CRUD operations with real-time validation
- **Responsive Design**: Mobile-first approach with tablet and desktop adaptations
- **User-specific Data**: Each user has their own isolated ticket data

## Tech Stack

- PHP 8.0+
- Twig 3.x (Templating Engine)
- JSON-based database (no SQL required)
- Vanilla JavaScript for frontend interactions
- CSS3 with custom properties

## Setup Instructions

1. **Install dependencies**
   ```bash
   composer install
Configure web server
Point your web server to the public/ directory
Ensure URL rewriting is enabled (mod_rewrite for Apache)
File permissions

bash
chmod 755 data/
chmod 644 data/database.json
Access the application
Open your web server URL in the browser.

Project Structure
text
ticket-app-twig/
├── public/          # Web server root
├── src/            # PHP source code
│   ├── controllers/ # Request handlers
│   ├── models/     # Data models
│   ├── services/   # Business logic
│   └── utils/      # Constants and helpers
├── templates/      # Twig templates
├── data/          # JSON database storage
└── vendor/        # Composer dependencies
Key Features Implemented
User Authentication: Session-based authentication

Protected Routes: Dashboard and Tickets require authentication
Ticket CRUD: Create, read, update, delete tickets with validation
User Isolation: Each user sees only their own tickets
Responsive Design: Works on mobile, tablet, and desktop
Form Validation: Server-side validation with error messages
Toast Notifications: Success and error feedback

Data Storage
User data and tickets are stored in data/database.json
Each user has isolated data - no sharing between accounts
Data persists across sessions

Security Features
Session-based authentication

Input validation and sanitization

CSRF protection (recommended to add tokens)

User data isolation

text

## Twig App Features:

✅ **Same functionality as React/Vue apps**
✅ **User-specific ticket data** (no sharing between users)
✅ **Proper authentication with PHP sessions**
✅ **CRUD operations with server-side validation**
✅ **Responsive design with same styling**
✅ **Toast notifications**
✅ **Protected routes**
✅ **JSON database storage**

The Twig app now has all the same features as the React and Vue apps, including:
- User registration and login
- User-specific ticket isolation
- Ticket CRUD operations
- Same responsive design with wave background
- Mobile-friendly interface
- Form validation with error messages

You can test the application by setting up a PHP server and verifying that all features work correctly, including the user data isolation we implemented across all three frameworks.
